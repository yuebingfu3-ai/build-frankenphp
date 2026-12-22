<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
/**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
protected $dontReport = [
 
];

/**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
protected $dontFlash = [
"\x70\x61\x73\x73\x77\x6f\x72\x64",
"\x70\x61\x73\x73\x77\x6f\x72\x64\x5f\x63\x6f\x6e\x66\x69\x72\x6d\x61\x74\x69\x6f\x6e",
];

/**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
public function report(Throwable $exception)
{
parent::report($exception);
}

/**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
public function render($request, Throwable $exception)
{
if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
if ($exception->getStatusCode() == 404) {
if (!\App\Module\Base::leftExists($request->getRequestUri(), "\x2f\x61\x70\x69")) {
return response()->view("\x6d\x61\x69\x6e", ["\x76\x65\x72\x73\x69\x6f\x6e" => \App\Module\Base::getVersion()]);
}
}
}
return parent::render($request, $exception);
}
}
