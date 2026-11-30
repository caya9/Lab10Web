<?php
try {
    $dbKat = new Database();
    $daftarKategori = [];
    foreach ($dbKat->getAllKategori() as $k) {
        $daftarKategori[$k["nama"]] = $k["nama"];
    }
} catch (Throwable $e) {
    $daftarKategori = ["Lainnya" => "Lainnya"];
}
$daftarStatus = ["draft" => "Draft", "publish" => "Publish"];

function artikelValidasi(array $in, array $kategori, array $status)
{
    $data = [
        "judul"    => trim($in["judul"] ?? ""),
        "kategori" => $in["kategori"] ?? "",
        "status"   => $in["status"] ?? "",
        "isi"      => trim($in["isi"] ?? "")
    ];
    $err = [];
    if ($data["judul"] === "")                    $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 150)      $err["judul"] = "Judul maksimal 150 karakter.";
    if (!isset($kategori[$data["kategori"]]))     $err["kategori"] = "Kategori tidak valid.";
    if (!isset($status[$data["status"]]))         $err["status"] = "Status tidak valid.";
    if ($data["isi"] === "")                      $err["isi"] = "Isi artikel wajib diisi.";
    return [$data, $err];
}

function artikelForm($label, array $kategori, array $status, array $values, array $errors)
{
    $form = new Form("", $label);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori", "Kategori", "select", $kategori);
    $form->addField("status", "Status", "radio", $status, ["value" => "draft"]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}