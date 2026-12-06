<?php

function checkRepeatedKey(array $data): void
{
    expect($data['key'])->toEqual('wrong');
    expect($data['key'])->toEqual('right');
}

function checkNumericKey(array $data): void
{
    expect($data[1])->toEqual('wrong');
    expect($data['1'])->toEqual('right');
}

function checkUnknownKey(array $data, string $key): void
{
    expect($data['key'])->toEqual('wrong');
    expect($data[$key])->toEqual('right');
}
