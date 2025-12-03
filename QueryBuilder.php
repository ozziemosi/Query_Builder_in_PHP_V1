<?php

class QueryBuilder
{
    protected $select = '*';
    protected $from = '';
    protected $limit = '';
    protected $offset = '';
    protected $order = '';

    protected $dataArr = [];
    protected $where = [];
    protected $orWhere = [];

    protected $con = null;
    public function __construct()
    {
        $str = "mysql:host=" . DB_HOST . ';dbname=' . DB_NAME;
        $this->con = new PDO($str, DB_USER, DB_PASS);
    }

    public function where(string $column, string $operator, string $value, string $mode = "and"): QueryBuilder
    {
        if($mode == "and")
            $this->where[] = " $column $operator :$column ";
        else
            $this->orWhere[] = " $column $operator :$column ";
        $this->dataArr[$column] = $value;
        return $this;
    }

    public function andWhere(string $column, string $operator, string $value): QueryBuilder
    {
        $this->where($column,$operator,$value);
        $this->dataArr[$column] = $value;
        return $this;
    }

    public function orWhere(string $column, string $operator, string $value): QueryBuilder
    {
        $this->where($column, $operator, $value, 'or');
        return $this;
    }

    public function select(string ...$columns):QueryBuilder
    {
        $this->select = ' '.implode(',', $columns).' ';
        return $this;
    }
    
    public function table(string $table):QueryBuilder
    {
        $this->from = $table;
        return $this;
    }

    public function from(string $table):QueryBuilder
    {
        $this->from = $table;
        return $this;
    }

    public function limit(int $count):QueryBuilder
    {
        $this->limit = $count;
        return $this;
    }

    public function offset(int $count):QueryBuilder
    {
        $this->offset = $count;
        return $this;
    }

    public function orderBy(string $column, string $type = 'DESC'):QueryBuilder
    {
        $this->order = " ORDER BY $column $type ";
        return $this;
    }

    public function get()
    {
        $sql = $this->buildQuery();
        return $this->query($sql)->fetch($this->con::FETCH_OBJ);
    }

    public function getAll()
    {
        $sql = $this->buildQuery();
        return $this->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }

    public function insert(array $data)
    {
        $this->dataArr = array_merge($this->dataArr,$data);

        $sql = $this->buildQuery("insert", $data);
        $this->query($sql);
        return $this->con->lastInsertId();
    }

    public function update(array $data)
    {
        $this->dataArr = array_merge($this->dataArr,$data);

        $sql = $this->buildQuery("update", $data);
        return $this->query($sql)->rowCount();
    }

    public function delete()
    {
        $sql = $this->query('delete');
        return $this->query($sql)->rowCount();
    }

    public function raw(string $sql, array $data = [])
    {
        $this->dataArr = $data;
       return $this->query($sql)->fetchAll($this->con::FETCH_OBJ);

    }

    private function buildQuery(string $mode = 'select', array $data = [])
    {
        $sql = '';

        if($mode == 'select'){
            $sql = ' SELECT '. $this->select . ' FROM '. $this->from . ' ';
        
            if(!empty($this->where))
                $sql .= ' WHERE '. implode(' AND ', $this->where);

            if(!empty($this->orWhere)){
                if(!empty($this->where))
                    $sql .= ' OR '. implode(' OR ', $this->orWhere);
                else
                    $sql .= ' WHERE '. implode(' OR ', $this->orWhere);
            }
        }
        elseif($mode == 'update'){
            $sql = ' UPDATE ' . $this->from . ' SET ';
            
            foreach($data as $key => $value) {
                $sql .=" $key = :$key,";
            }

            $sql = rtrim($sql, ',');

            if(!empty($this->where))
                $sql .= ' WHERE '. implode(' AND ', $this->where);

            if(!empty($this->orWhere)){
                if(!empty($this->where))
                    $sql .= ' OR '. implode(' OR ', $this->orWhere);
                else
                    $sql .= ' WHERE '. implode(' OR ', $this->orWhere);
            }
        }
        elseif($mode == 'insert'){
            $keys = array_keys($data);
            $sql = ' INSERT INTO ' . $this->from . ' ('.implode(',', $keys).') VALUES (:'.implode(',:', $keys).') ';
        }
        elseif($mode == 'delete'){
            $sql = ' DELETE FROM '. $this->from . ' ';
        
            if(!empty($this->where))
                $sql .= ' WHERE '. implode(' AND ', $this->where);

            if(!empty($this->orWhere)){
                if(!empty($this->where))
                    $sql .= ' OR '. implode(' OR ', $this->orWhere);
                else
                    $sql .= ' WHERE '. implode(' OR ', $this->orWhere);
            }
        }

        if ($mode != 'insert') 
        {
            if(!empty($this->order))
                $sql .= $this->order;

            if(!empty($this->limit))
                $sql .= ' LIMIT ' . intval($this->limit);

            if(!empty($this->offset))
                $sql .= ' OFFSET ' . intval($this->offset);
        }

        return trim(preg_replace("/\s+/", ' ', $sql));

    }

    private function query(string $sql)
    {
        $stmt = $this->con->prepare($sql);
        $stmt->execute($this->dataArr);
        $this->setDefaults();
        return $stmt;
    }

    private function setDefaults()
    {
        $this->select = '*';
        $this->from = '';
        $this->limit = '';
        $this->offset = '';
        $this->order = '';

        $this->dataArr = [];
        $this->where = [];
        $this->orWhere = [];
    }
}
?>


