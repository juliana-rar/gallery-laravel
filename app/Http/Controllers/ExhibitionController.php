<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\SiteSettings;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    private const MONTHS_ES = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

    private const MONTHS_EN = ['', 'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];

    private const WEEKDAYS_ES = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

    private const WEEKDAYS_EN = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    public function manage(Request $request)
    {
        if ($request->isMethod('post')) {
            $title = trim((string) $request->input('title'));
            $start = $request->input('start_date');
            if ($title && $start) {
                Exhibition::create([
                    'title' => $title,
                    'title_en' => trim((string) $request->input('title_en')),
                    'location' => trim((string) $request->input('location')),
                    'location_en' => trim((string) $request->input('location_en')),
                    'start_date' => $start,
                    'end_date' => $request->input('end_date') ?: null,
                    'description' => trim((string) $request->input('description')),
                    'description_en' => trim((string) $request->input('description_en')),
                    'url' => trim((string) $request->input('url')),
                ]);

                return redirect()->route('user_profile.exhibitions_manage')->with('success', 'Exhibición añadida');
            }

            return redirect()->route('user_profile.exhibitions_manage')
                ->with('warning', 'Faltan el título o la fecha de inicio');
        }

        return view('user_profile.exhibitions_manage', [
            'exhibitions' => Exhibition::orderBy('start_date')->get(),
            'today' => today(),
        ]);
    }

    public function updateHero(Request $request)
    {
        $s = SiteSettings::current();
        if ($request->hasFile('exhibitions_hero_image')) {
            $s->exhibitions_hero_image = $request->file('exhibitions_hero_image')->store('site', 'public');
            $s->save();

            return redirect()->route('user_profile.exhibitions_manage')->with('success', 'Hero de exhibiciones actualizado');
        }

        return redirect()->route('user_profile.exhibitions_manage');
    }

    public function edit(Request $request, int $pk)
    {
        $ex = Exhibition::findOrFail($pk);
        $title = trim((string) $request->input('title'));
        $start = $request->input('start_date');
        if ($title) {
            $ex->title = $title;
        }
        if ($start) {
            $ex->start_date = $start;
        }
        $ex->title_en = trim((string) $request->input('title_en'));
        $ex->location = trim((string) $request->input('location'));
        $ex->location_en = trim((string) $request->input('location_en'));
        $ex->end_date = $request->input('end_date') ?: null;
        $ex->description = trim((string) $request->input('description'));
        $ex->description_en = trim((string) $request->input('description_en'));
        $ex->url = trim((string) $request->input('url'));
        $ex->save();

        return redirect()->route('user_profile.exhibitions_manage')->with('success', 'Exhibición actualizada');
    }

    public function destroy(int $pk)
    {
        Exhibition::findOrFail($pk)->delete();

        return redirect()->route('user_profile.exhibitions_manage')->with('success', 'Exhibición eliminada');
    }

    /** Public month calendar of exhibitions. */
    public function calendar(Request $request)
    {
        $today = CarbonImmutable::today();
        $year = (int) $request->input('year', $today->year);
        $month = (int) $request->input('month', $today->month);
        if ($month < 1 || $month > 12) {
            $year = $today->year;
            $month = $today->month;
        }

        // Build weeks (Mon–Sun) covering the whole month, like Python's Calendar.
        $firstOfMonth = CarbonImmutable::create($year, $month, 1);
        $gridStart = $firstOfMonth->startOfWeek(CarbonImmutable::MONDAY);
        $gridEnd = $firstOfMonth->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $firstDay = $gridStart;
        $lastDay = $gridEnd;

        $exhibitions = Exhibition::where('start_date', '<=', $lastDay->toDateString())
            ->where(function ($q) use ($firstDay) {
                $q->where('end_date', '>=', $firstDay->toDateString())
                    ->orWhere(function ($q2) use ($firstDay) {
                        $q2->whereNull('end_date')
                            ->where('start_date', '>=', $firstDay->toDateString());
                    });
            })
            ->get();

        $weeks = [];
        $cursor = $gridStart;
        while ($cursor <= $gridEnd) {
            $row = [];
            for ($i = 0; $i < 7; $i++) {
                $items = $exhibitions->filter(function ($e) use ($cursor) {
                    $start = CarbonImmutable::parse($e->start_date);
                    $end = CarbonImmutable::parse($e->last_day);

                    return $cursor->gte($start) && $cursor->lte($end);
                })->values();

                $row[] = [
                    'date' => $cursor,
                    'day' => $cursor->day,
                    'in_month' => $cursor->month === $month,
                    'is_today' => $cursor->isSameDay($today),
                    'items' => $items,
                ];
                $cursor = $cursor->addDay();
            }
            $weeks[] = $row;
        }

        $upcoming = Exhibition::where(function ($q) use ($today) {
            $q->where('end_date', '>=', $today->toDateString())
                ->orWhere(function ($q2) use ($today) {
                    $q2->whereNull('end_date')->where('start_date', '>=', $today->toDateString());
                });
        })->orderBy('start_date')->limit(12)->get();

        [$prevYear, $prevMonth] = $month === 1 ? [$year - 1, 12] : [$year, $month - 1];
        [$nextYear, $nextMonth] = $month === 12 ? [$year + 1, 1] : [$year, $month + 1];

        $weekdays = [];
        foreach (self::WEEKDAYS_ES as $i => $es) {
            $weekdays[] = ['es' => $es, 'en' => self::WEEKDAYS_EN[$i]];
        }

        return view('user_profile.exhibitions', [
            'weeks' => $weeks,
            'upcoming' => $upcoming,
            'year' => $year,
            'month' => $month,
            'month_name' => self::MONTHS_ES[$month],
            'month_name_en' => self::MONTHS_EN[$month],
            'weekdays' => $weekdays,
            'prev_year' => $prevYear, 'prev_month' => $prevMonth,
            'next_year' => $nextYear, 'next_month' => $nextMonth,
            'today' => $today,
        ]);
    }
}
