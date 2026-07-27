<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AjusteProdutosFiliais extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('filiais', function (Blueprint $table) {
        $table->id();
        $table->string('filial', 150);
        $table->timestamps();
        });

        Schema::create('produto_filiais', function (Blueprint $table) {
        $table->id();
        $table->foreignId('produto_id')->constrained('produtos');
        $table->foreignId('filial_id')->constrained('filiais');
        $table->decimal('preco_venda', 8, 2);
        $table->integer('estoque_minimo');
        $table->integer('estoque_maximo');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->decimal('preco_venda', 8, 2)->default(0.00);
            $table->integer('estoque_minimo')->default(0);
            $table->integer('estoque_maximo')->default(0);


        });

        Schema::dropIfExists('produto_filiais');

        Schema::dropIfExists('filiais');

    }


    }

