<?php

namespace App\Console\Commands;

use App\Actions\Orders\PlaceOrderAction;
use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ImportOrders extends Command
{
    protected $signature = 'orders:import {file}';

    protected $description = 'Importa los pedidos de un archivo CSV';

    public function handle(PlaceOrderAction $placeOrder): int
    {
        $file = fopen($this->argument('file'), 'r');
        $columns = fgetcsv($file, escape: '');
        $line = 1;
        $failed = 0;

        while ($values = fgetcsv($file, escape: '')) {
            $line++;

            try {
                $row = array_combine($columns, $values);
                $order = $this->importRow($row, $placeOrder);
                $this->info("Fila {$line}: pedido {$order->id}.");
            } catch (Throwable $exception) {
                report($exception);
                $this->error(
                    "Fila {$line}: {$exception->getMessage()}"
                );
                $failed++;
            }
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function importRow(
        array $row, PlaceOrderAction $placeOrder,
    ): Order {
        $data = Validator::make($row, [
            'email' => 'required|email|exists:users,email',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:10',
        ])->validate();

        return $placeOrder(
            User::where('email', $data['email'])->firstOrFail(),
            [Arr::only($data, ['product_id', 'quantity'])],
            Arr::only($data, ['street', 'city', 'zip']),
        );
    }
}
