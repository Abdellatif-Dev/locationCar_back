<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Notification;
use App\Events\CommandeCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function index()
    {
        // كنجيبو كاع الطلبات بلا Pagination
        return Commande::with('car')->latest()->get();
    }
    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'client_nom' => 'required',
            'client_telephone' => 'required',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'prix_total' => 'required|numeric'
        ]);

        // 1. إنشاء الطلبية
        $commande = Commande::create($request->all());

        // 2. إنشاء الإشعار
        $notification = Notification::create([
            'commande_id' => $commande->id,
            'client_nom' => $commande->client_nom,
            'client_telephone' => $commande->client_telephone,
            'date_debut' => $commande->date_debut,
            'date_fin' => $commande->date_fin,
            'prix_total' => $commande->prix_total,
            'statut' => 'en_attente'
        ]);

        // 3. بث الإشعار (Broadcasting)
        event(new CommandeCreated($notification));

        return response()->json(['message' => 'Commande créée avec succès', 'commande' => $commande], 201);
    }


    public function updateStatus(Request $request, $id)
    {
        // 1. كنجبدو الطلبية مع الطوموبيلة ديالها باستعمال العلاقة (Relationship)
        $commande = Commande::with('car')->findOrFail($id);

        // كنستعملو Transaction باش إلا وقع مشكل فجدول الطوموبيلات، ما يتغيرش حتى جدول الطلبيات
        DB::transaction(function () use ($commande, $request) {

            // 2. تحديث حالة الطلبية
            $commande->update(['statut' => $request->statut]);

            // 3. تحديث حالة الإشعار
            Notification::where('commande_id', $commande->id)
                ->update(['statut' => $request->statut]);

            // 4. تحديث حالة الطوموبيلة بناءً على حالة الطلب
            $car = $commande->car;

            if ($request->statut === 'en_cours') {
                // إلا بدا الكراء، الطوموبيلة كتولي Louée
                $car->update(['statut' => 'louee']);
            } elseif ($request->statut === 'terminee' || $request->statut === 'annulee') {
                // إلا سالا الكراء أو تلغى الطلب، الطوموبيلة كترجع Disponible
                $car->update(['statut' => 'disponible']);
            }
        });

        return response()->json([
            'message' => 'Statut de la commande et du véhicule mis à jour avec succès'
        ]);
    }

    public function destroy($id)
    {
        Commande::destroy($id);
        return response()->json(['message' => 'Commande supprimée']);
    }
}