<?php

namespace Tests\Unit;

use App\Support\Paginering;
use PHPUnit\Framework\TestCase;

class PagineringTest extends TestCase
{
    public function test_tweede_pagina_begint_na_vier_records(): void
    {
        $paginering = new Paginering;

        $this->assertSame(4, Paginering::PER_PAGINA);
        $this->assertSame(0, $paginering->offset(1));
        $this->assertSame(4, $paginering->offset(2));
        $this->assertSame(2, $paginering->aantalPaginas(6));
    }
}
