<?php

namespace App\Model;


use Closure;

class DBClause
{
private $identify;

public function __construct()
{
$this->identify = "";
}

public function on($first, $operator = null, $second = null, $boolean = "\x61\x6e\x64")
{
$identify = $this->addEncode($first);
$identify.= $this->addEncode($operator);
$identify.= $this->addEncode($second);
$identify.= $this->addEncode($boolean);
$this->identify.= $identify;
}

public function orOn($first, $operator = null, $second = null)
{
$this->on($first, $operator, $second, "\x6f\x72");
}

public function toString()
{
return $this->identify;
}

private function addEncode($value)
{
$encodeName = "";
if (is_array($value)) {
ksort($value);
foreach ($value AS $key => $val) {
$encodeName .= "\x3a" . $key . "\x3d" . $this->addEncode($val) . "\x3b";
}
} elseif ($value instanceof Closure) {
$join = new DBClause();
call_user_func($value, $join);
$encodeName .= "\x3a" . $join->toString() . "\x3b";
} elseif (is_string($value) || is_numeric($value)) {
$encodeName .= "\x3a" . $value . "\x3b";
} else {
$encodeName .= "\x3a" . var_export($value, true) . "\x3b";
}
return $encodeName;
}
}