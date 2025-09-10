<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Course;

class CheckCoursePurchase
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $course = Course::where('slug', $request->route('slug'))->firstOrFail();
        
        if (!auth()->user()->courses->contains($course->id)) {
            return redirect()->route('courses.index')
                ->with('error', 'Anda belum membeli kursus ini.');
        }
        
        return $next($request);
    }
}
