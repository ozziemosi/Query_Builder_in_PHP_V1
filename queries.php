<?php

$qb = new QueryBuilder;

$qb->table('users')->get();
$qb->table('users')->getAll();

$qb->from('users')->get();

$qb->select('name','email')
    ->from('users')
    ->where('name', '=','john')
    ->orderBy('id', 'desc')
    ->limit(10)
    ->offset(10)
    ->get();

$qb->select('name','email', 'created_at as created')
    ->from('users')
    ->leftJoin('posts','posts.user_id','=', 'users.id')
    ->where('name','=','john')
    ->orWhere('name', '=', 'peter')
    ->andWhere('name','!=','mary')
    ->limit(10)
    ->orderBy('id','desc')
    ->get();

$qb->select('name','email','id as ID')->from('users')->get();

$qb->from('users')->count('*')->get();
$qb->from('users')->max('id')->get();
$qb->from('users')->avg('id')->get();
$qb->from('users')->min('id')->get();
$qb->from('users')->max('id')->get();
$qb->from('posts')->sum('id')->groupBy('users_id')->get();


$qb->table('users')->insert(['name'=>'jane']);

$qb->table('users')
    ->where('name','=','john')
    ->orWhere('name','=','peter')
    ->update(['name'=>'jane']);

$qb->table('users')
    ->where('name','=','john')
    ->orWhere('name','=','peter')
    ->delete();

?>