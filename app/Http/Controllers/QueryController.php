<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Order;

class QueryController extends Controller
{
    
    // PUNTO 2: Recupera todos los pedidos asociados al usuario con ID 2.

    public function ej2_qb(){
        $orders = DB::table('orders')->where('user_id', 2)->get();
        return response()->json($orders);
    }

    public function ej2_eloquent(){
        //$user = User::find(2);
        //$orders = $user->orders; // Usando la relación definida en el modelo User
        //return response()->json($orders);

        $orders = Order::where('user_id', 2)->get();
        return response()->json($orders);
    }


    // PUNTO 3: Recupera todos los pedidos + nombre y correo de usuario (JOIN)

    public function ej3_qb(){
        $results = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name', 'users.email')
            ->get();

        return response()->json($results);
    }


    // PUNTO 4: Recupera todos los pedidos cuyo total este entre $100 y $250

    public function ej4_qb(){
        $orders = DB::table('orders')
            ->whereBetween('total', [100, 250])
            ->get();

        return response()->json($orders);
    }

    // PUNTO 5: Usuarios que su nombre empiece con R. Si es vacío, devolver excepción

    public function ej5_qb(){
        $users = DB::table('users')
            ->where('name', 'like', 'N%')
            ->get();

        if ($users->isEmpty()) {
            return response()->json(['error' => 'No se encontraron usuarios con nombre que empiecen con R.'], 404);
        }else{
            return response()->json($users);
        }
    }
    

    // PUNTO 6: Conteo de todos los registros de ordenes del usuario con ID 5 y tambien la sumatoria de todos los totales de sus ordenes

    public function ej6_qb(){
        $orderCount = DB::table('orders')
            ->where('user_id', 5)
            ->count();

        $totalSum = DB::table('orders')
            ->where('user_id', 5)
            ->sum('total');

        return response()->json([
            'userId' => 5,
            'NumeroOrdenes' => $orderCount,
            'TotalSum' => $totalSum,
        ]);
    }


        // PUNTO 7: Todos los pedidos ordenados descendentemente por total unido con la información de sus usuarios

        public function ej7_qb(){
            $orders = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->select('orders.product', 'orders.total', 'orders.quantity', 'users.name', 'users.email')
                ->orderBy('orders.total', 'desc')
                ->get();

            return response()->json($orders);
        }

        //Punto 8: Obtén la suma total del campo "total" en la tabla de pedidos
        //usando query builder.
        
        public function ej8_qb(){

        $totalPedidos = DB::table('pedidos')->sum('total');

        return response()->json($totalPedidos);


        }

        //Punto 9: Encuentra el pedido más económico, junto con el nombre del usuario asociado.
        //usando eloquent

        public function ej9_qb(){

        $PedidoEconomico = Order::with('user')  // Carga la relación con el modelo User
        ->orderBy('total', 'asc')  // Ordena por el campo 'total' de forma ascendente
        ->first();  // Obtiene el primer registro (el más económico)

    
            return response()->json($PedidoEconomico);
        }

        //Punto 10: Obtén el producto, la cantidad y el total de cada pedido, agrupándolos por usuario.
        //realizado con QueryBuilder

        public function ej10_qb(){
        
        
        $orders = DB::table('orders')
        ->join('users', 'orders.user_id', '=', 'users.id')
        ->select('users.name', 'orders.product', 'orders.quantity', 'orders.total')
        ->orderBy('users.name')
        ->get();

        foreach ($orders as $order) {
        echo "Usuario: {$order->name}, Producto: {$order->product}, Cantidad: {$order->quantity}, Total: {$order->total}<br>";
        }

        }
    


}
