<?php

namespace helpers;

function filter_data_sepeda($data, $tipe)
{


    $newdata = [];

    if (!$tipe) {
        foreach ($data as $sepeda) {
            foreach ($sepeda['items'] as $item) {
                $newdata[] = $item;
            }
        }

        return $newdata;
    }

    foreach ($data as $sepeda) {
        if ($sepeda['tipe'] == $tipe) {
            $newdata = $sepeda['items'];
        }
    }

    return $newdata;
}

function filter_by_id($data, $id)
{
    $detail_sepeda = null;
    foreach ($data as $sepeda) {
        if ($sepeda['id'] == $id) {
            $detail_sepeda = $sepeda;
        }
    }

    return $detail_sepeda;
}

