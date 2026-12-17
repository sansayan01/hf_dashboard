<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * Public, read-only district aggregate for the hforg.in website.
 *
 * Powers the "Where We Work" section: district-wise team (DM/BM/RM)
 * and blocks covered, derived live from dashboard users. Only fields
 * that are already public on the website are exposed (names + block).
 */
class PublicDistrictController extends Controller
{
    public function index(): JsonResponse
    {
        $rows = User::query()
            ->whereIn('users.designation', ['dm', 'bm', 'rm'])
            ->where('users.status', 'active')
            ->join('user_profiles', 'user_profiles.user_id', '=', 'users.id')
            ->whereNotNull('user_profiles.district')
            ->where('user_profiles.district', '!=', '')
            ->select(
                'users.designation',
                'user_profiles.full_name',
                'user_profiles.district',
                'user_profiles.block'
            )
            ->orderBy('user_profiles.district')
            ->orderBy('users.designation')
            ->get();

        $grouped = [];

        foreach ($rows as $row) {
            $districtName = trim((string) $row->district);
            if ($districtName === '') {
                continue;
            }

            $key = mb_strtolower($districtName);
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'name' => $districtName,
                    'blocksSet' => [],
                    'managers' => [],
                    'blockManagers' => [],
                    'relationshipManagers' => [],
                ];
            }

            $block = trim((string) ($row->block ?? ''));
            if ($block !== '') {
                $grouped[$key]['blocksSet'][mb_strtolower($block)] = true;
            }

            $personName = trim((string) $row->full_name);
            if ($personName === '') {
                continue;
            }

            $entry = ['name' => $personName];
            if ($block !== '') {
                $entry['block'] = $block;
            }

            if ($row->designation === 'dm') {
                $grouped[$key]['managers'][] = ['name' => $personName];
            } elseif ($row->designation === 'bm') {
                $grouped[$key]['blockManagers'][] = array_merge($entry, ['block' => $block ?: null]);
            } elseif ($row->designation === 'rm') {
                $grouped[$key]['relationshipManagers'][] = array_merge($entry, ['block' => $block ?: null]);
            }
        }

        $districts = [];
        foreach ($grouped as $group) {
            $districts[] = [
                'name' => $group['name'],
                'blocks' => count($group['blocksSet']),
                'managers' => $group['managers'],
                'blockManagers' => $group['blockManagers'],
                'relationshipManagers' => $group['relationshipManagers'],
            ];
        }

        usort($districts, static fn ($a, $b) => strcmp($a['name'], $b['name']));

        return response()
            ->json(['districts' => $districts])
            ->header('Cache-Control', 'public, max-age=300');
    }
}
