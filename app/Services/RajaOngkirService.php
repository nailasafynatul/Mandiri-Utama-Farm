<?php
 
namespace App\Services;
 
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
 
class RajaOngkirService
{
    protected string $baseUrl = 'https://rajaongkir.komerce.id/api/v1';
 
    /**
     * Cari destinasi domestik berdasarkan keyword.
     * Minimum 3 karakter, mengembalikan array kosong jika kurang.
     */
    public function getCities(string $keyword = ''): array
    {
        if (strlen(trim($keyword)) < 3) {
            return [];
        }
 
        try {
            $response = Http::komerce()
                ->timeout(10)
                ->get("{$this->baseUrl}/destination/domestic-destination", [
                    'search' => trim($keyword),
                    'limit'  => 20,
                    'offset' => 0,
                ]);
 
            if ($response->failed()) {
                Log::error('Komerce getCities Error: ' . $response->status() . ' - ' . $response->body());
                return [];
            }
 
            $responseData = $response->json();
            $actualData   = $responseData['data'] ?? null;
 
            if (!is_array($actualData) || empty($actualData)) {
                Log::warning('Komerce getCities: format tidak dikenal: ' . json_encode($responseData));
                return [];
            }
 
            return $actualData;
 
        } catch (\Exception $e) {
            Log::error('Komerce getCities Exception: ' . $e->getMessage());
            return [];
        }
    }
 
    /**
     * Hitung ongkos kirim.
     * $originId dan $destinationId adalah subdistrict ID integer dari Komerce.
     */
    public function calculateCost(int $originId, int $destinationId, int $weightInGrams, string $courier): array
    {
        try {
            $response = Http::komerce()
                ->timeout(10)
                ->post("{$this->baseUrl}/calculate/domestic-cost", [
                    'origin'      => $originId,
                    'destination' => $destinationId,
                    'weight'      => $weightInGrams,
                    'courier'     => strtolower($courier),
                ]);
 
            if ($response->failed()) {
                Log::error('Komerce calculateCost Error: ' . $response->status() . ' - ' . $response->body());
                return $this->getDummyCosts();
            }
 
            $responseData = $response->json();
            $actualData   = $responseData['data'] ?? $responseData['results'] ?? null;
 
            if (!is_array($actualData) || empty($actualData)) {
                Log::warning('Komerce calculateCost: format tidak dikenal: ' . json_encode($responseData));
                return $this->getDummyCosts();
            }
 
            return $actualData;
 
        } catch (\Exception $e) {
            Log::error('Komerce calculateCost Exception: ' . $e->getMessage());
            return $this->getDummyCosts();
        }
    }
 
    /**
     * Fallback dummy costs jika API ongkir gagal.
     */
    protected function getDummyCosts(): array
    {
        return [
            [
                'service'     => 'REG',
                'description' => 'Layanan Reguler',
                'cost'        => 15000,
                'etd'         => '2-3 Hari',
            ],
            [
                'service'     => 'YES',
                'description' => 'Yakin Esok Sampai',
                'cost'        => 30000,
                'etd'         => '1 Hari',
            ],
            [
                'service'     => 'OKE',
                'description' => 'Ongkos Kirim Ekonomis',
                'cost'        => 10000,
                'etd'         => '4-5 Hari',
            ],
        ];
    }
}