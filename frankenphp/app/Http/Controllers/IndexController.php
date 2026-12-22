<?php

namespace App\Http\Controllers;

use App\Module\Base;
use Redirect;


/**
 * 页面
 * Class IndexController
 * @package App\Http\Controllers
 */
class IndexController extends Controller
{

public function __invoke($method, $action = "", $child = "")
{
$app = $method ? $method : "\x6d\x61\x69\x6e";
if ($action) {
$app .= "__" . $action;
}
if (!method_exists($this, $app)) {
$app = "\x6d\x61\x69\x6e";
}
return $this->$app($child);
}

/**
     * 首页
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
public function main()
{
return view("\x6d\x61\x69\x6e", ["\x76\x65\x72\x73\x69\x6f\x6e" => Base::getVersion()]);
}

/**
     * 接口文档
     * @return \Illuminate\Http\RedirectResponse
     */
public function api()
{
return Redirect::to(Base::fillUrl("\x64\x6f\x63\x73"), 301);
}
}
