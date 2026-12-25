<?php

namespace App\Http\Controllers;

use App\Enums\UniversityType;
use App\Http\Requests\UniversityRequest;
use App\Models\University;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UniversityController extends Controller
{
    // Four pages show the same cards: state, private, with YÖS and with SAT. The route says which one it is.
    // أربع صفحات تعرض البطاقات نفسها، والعنوان يحدد أيها المطلوبة
    public function index(string $list): View
    {
        $universities = match ($list) {
            'state' => University::where('type', UniversityType::State),
            'private' => University::where('type', UniversityType::Private),
            'yos' => University::where('accepts_yos', true),
            'sat' => University::where('accepts_sat', true),
        };

        return view('universities.index', [
            'list' => $list,
            'universities' => $universities->orderBy('slug')->paginate(12),
        ]);
    }

    public function show(University $university): View
    {
        return view('universities.show', ['university' => $university]);
    }

    // Universities that hold or accept the YÖS exam, the next registration first and those without a date last.
    // الجامعات التي تقبل امتحان اليوس، الأقرب تسجيلًا أولًا ومن لم تعلن موعدًا أخيرًا
    public function schedule(): View
    {
        return view('universities.schedule', [
            'universities' => University::where('accepts_yos', true)
                ->orderByRaw('registration_starts_on is null')
                ->orderBy('registration_starts_on')
                ->orderBy('slug')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('universities.form', ['university' => new University]);
    }

    public function store(UniversityRequest $request): RedirectResponse
    {
        $university = University::create($request->details());

        return redirect()->route('universities.show', $university)->with('status', __('site.university.added'));
    }

    public function edit(University $university): View
    {
        return view('universities.form', ['university' => $university]);
    }

    public function update(UniversityRequest $request, University $university): RedirectResponse
    {
        $university->update($request->details());

        return redirect()->route('universities.show', $university)->with('status', __('site.university.changed'));
    }

    public function destroy(University $university): RedirectResponse
    {
        $list = $university->type === UniversityType::Private ? 'universities.private' : 'universities.index';
        $university->delete();

        return redirect()->route($list)->with('status', __('site.university.deleted'));
    }
}
