<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FaceDescriptor;

class FaceDescriptorController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'descriptor' => 'required|array',
        ]);

        $user = Auth::user();

        FaceDescriptor::updateOrCreate(
            ['user_id' => $user->id],
            ['descriptor' => $request->descriptor]
        );

        return response()->json(['message' => 'Wajah berhasil disimpan.']);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'descriptor' => 'required|array',
        ]);

        $inputDescriptor = $request->descriptor;

        $faceDescriptors = \App\Models\FaceDescriptor::with('user')->get();

        $threshold = 0.45; // Semakin kecil, semakin ketat kecocokannya

        $matchedUser = null;
        $minDistance = INF;

        foreach ($faceDescriptors as $fd) {
            $storedDescriptor = $fd->descriptor;

            // Hitung Euclidean distance
            $distance = $this->euclideanDistance($storedDescriptor, $inputDescriptor);

            if ($distance < $minDistance && $distance < $threshold) {
                $minDistance = $distance;
                $matchedUser = $fd->user;
            }
        }

        if ($matchedUser) {
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $matchedUser->id,
                    'name' => $matchedUser->name,
                    'email' => $matchedUser->email,
                    // Tambah info lainnya jika perlu
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Wajah tidak dikenali.'], 404);
    }

    private function euclideanDistance($a, $b)
    {
        $sum = 0;
        for ($i = 0; $i < count($a); $i++) {
            $sum += ($a[$i] - $b[$i]) ** 2;
        }
        return sqrt($sum);
    }

    public function getDescriptor()
    {
        $user = Auth::user();

        $descriptor = FaceDescriptor::where('user_id', $user->id)->first();

        if (!$descriptor) {
            return response()->json(['error' => 'Descriptor not found'], 404);
        }

        return response()->json([
            'descriptor' => $descriptor->descriptor
        ]);
    }

}

