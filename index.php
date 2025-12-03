

<?php

require 'config.php';
require 'autoloader.php';

$QB = new QueryBuilder;
echo '<pre>';
print_r( $QB->raw('select * from users'));

// $res = $QB->table('users')->where('id','>',1)->delete();


// $res = $QB->table('users')
//     ->insert([
//         'name'=>'Jackson',
//         'email'=>'Jackson01@gmail.com',
//     ]);


// $res = $QB->table('users')
//     ->insert([
//         'name'=>'Jackson',
//         'email'=>'Jackson01@gmail.com',
//     ]);

// store update result so $res exists
// $res = $QB->table('users')
//     ->where('id','=',2)
//     ->update(['name'=>'Man']);




// print_r($res);

$res = $QB->select("name","email","id")
                ->from('users')
                ->where('id','=',2)
                ->limit(10)
                ->orderBy('id', 'asc')
                ->offset(0)
                ->getAll();

?>