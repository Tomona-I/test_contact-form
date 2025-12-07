<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contact;
use App\Models\Category;
use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Normalizer;

class CsvDownloadController extends Controller
{
    public function downloadCsv(Request $request)
    {
        // Build query with same filters as admin search so exported data
        // matches currently displayed results.
        $query = Contact::query();

        $name_email_filter = $request->input('name_email_filter');
        $gender_dropdown = $request->input('gender_dropdown');
        $category_dropdown = $request->input('category_dropdown');
        $date_calendar = $request->input('date_calendar');

        if (!empty($name_email_filter)) {
            $normalized_filter = Normalizer::normalize($name_email_filter, Normalizer::FORM_C);
            $query->where(function ($q) use ($normalized_filter) {
                $q->where(Contact::raw("CONCAT(last_name,first_name)"), 'like', '%' . $normalized_filter . '%')
                  ->orWhere('email', 'like', '%' . $normalized_filter . '%');
            });
        }

        if (!empty($gender_dropdown)) {
            $query->where('gender', $gender_dropdown);
        }

        if (!empty($category_dropdown)) {
            $query->where('category_id', $category_dropdown);
        }

        if (!empty($date_calendar)) {
            $query->whereDate('created_at', '=', $date_calendar);
        }

        // Determine whether there are search filters
        $hasFilter = !empty($name_email_filter) || !empty($gender_dropdown) || !empty($category_dropdown) || !empty($date_calendar);

        // If filters are applied, export the entire filtered result set (search results only).
        // If no filters, export only the currently displayed page (pagination)
        $page = max(1, (int) $request->input('page', 1));
        $perPage = (int) $request->input('per_page', 7);

        if ($hasFilter) {
            $contacts = $query->get();
        } else {
            $contacts = $query->skip(($page - 1) * $perPage)->take($perPage)->get();
        }
        $csvHeader = [
            'id',
            'category_id',
            'last_name',
            'first_name',
            'gender',
            'email',
            'tel',
            'detail',
            'address',
            'building',
            'created_at',
            'updated_at',
        ];

        $response = new StreamedResponse(function () use ($csvHeader, $contacts) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // BOMを付けてUTF-8を明示
            fputcsv($handle, $csvHeader);

            foreach ($contacts as $contact) {
                $row = array_map(function ($value) {
                    return mb_convert_encoding($value, 'UTF-8', 'auto');
                }, $contact->toArray());
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, Response::HTTP_OK, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="contacts.csv"',
        ]);

        return $response;
    }
}