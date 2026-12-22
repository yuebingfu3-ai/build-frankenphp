<?php

namespace App\Module;

use Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Writer\Exception;

class BillExport implements WithHeadings, WithEvents, FromCollection, WithTitle, WithStrictNullComparison
{
public $title;
public $headings = [];
public $data = [];
public $typeLists = [];
public $typeNumber = 0;

public function __construct($title, array $data)
{
$this->title = $title;
$this->data = $data;
}

public static function create($data = [], $title = "Sheet1") {
if (is_string($data)) {
list($title, $data) = [$data, $title];
}
if (!is_array($data)) {
$data = [];
}
return new BillExport($title, $data);
}

public function setTitle($title) {
$this->title = $title;
return $this;
}

public function setHeadings(array $headings) {
$this->headings = $headings;
return $this;
}

public function setData(array $data) {
$this->data = $data;
return $this;
}

public function setTypeList(array $typeList, $number = 0) {
$this->typeLists = $typeList;
$this->typeNumber = $number;
return $this;
}

public function store($fileName = "") {
if (empty($fileName)) {
$fileName = date("YmdHis") . "\x2e\x78\x6c\x73";
}
try {
return Excel::store($this, $fileName);
} catch (Exception $e) {
return "导出错误：" . $e->getMessage();
} catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
return "导出错误：" . $e->getMessage();
}
}

public function download($fileName = "") {
if (empty($fileName)) {
$fileName = date("YmdHis") . "\x2e\x78\x6c\x73";
}
try {
return Excel::download($this, $fileName);
} catch (Exception $e) {
return "导出错误：" . $e->getMessage();
} catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
return "导出错误：" . $e->getMessage();
}
}

/**
     * 导出的文件标题
     * @return string
     */
public function title(): string
{
return $this->title;
}

/**
     * 标题行
     * @return array
     */
public function headings(): array
{
return $this->headings;
}

/**
     * 导出的内容
     * @return \Illuminate\Support\Collection
     */
public function collection()
{
return collect($this->data);
}

/**
     * 设置单元格事件
     * @return array
     */
public function registerEvents(): array
{
return [
AfterSheet::Class => function (AfterSheet $event) {
$count = count($this->data);
foreach ($this->typeLists AS $cell => $typeList) {
if ($cell && $typeList) {
$p = $this->headings ? 1 : 0;
for ($i = 1 + $p; $i <= max($count, $this->typeNumber) + $p; $i++) {
$validation = $event->sheet->getDelegate()->getCell($cell . $i)->getDataValidation();
$validation->setType(DataValidation::TYPE_LIST);
$validation->setErrorStyle(DataValidation::STYLE_WARNING);
$validation->setAllowBlank(false);
$validation->setShowDropDown(true);
$validation->setShowInputMessage(true);
$validation->setShowErrorMessage(true);
$validation->setErrorTitle("\xe8\xbe\x93\xe5\x85\xa5\xe7\x9a\x84\xe5\x80\xbc\xe4\xb8\x8d\xe5\x90\x88\xe6\xb3\x95");
$validation->setError("\xe9\x80\x89\xe6\x8b\xa9\xe7\x9a\x84\xe5\x80\xbc\xe4\xb8\x8d\xe5\x9c\xa8\xe5\x88\x97\xe8\xa1\xa8\xe4\xb8\xad\xef\xbc\x8c\xe8\xaf\xb7\xe9\x80\x89\xe6\x8b\xa9\xe5\x88\x97\xe8\xa1\xa8\xe4\xb8\xad\xe7\x9a\x84\xe5\x80\xbc");
$validation->setPromptTitle("\xe4\xbb\x8e\xe5\x88\x97\xe8\xa1\xa8\xe4\xb8\xad\xe9\x80\x89\xe6\x8b\xa9");
$validation->setPrompt("\xe8\xaf\xb7\xe9\x80\x89\xe6\x8b\xa9\xe4\xb8\x8b\xe6\x8b\x89\xe5\x88\x97\xe8\xa1\xa8\xe4\xb8\xad\xe7\x9a\x84\xe5\x80\xbc");
$validation->setFormula1("\x22" . implode("\x2c", $typeList) . "\x22");
}
}
}
}
];
}
}