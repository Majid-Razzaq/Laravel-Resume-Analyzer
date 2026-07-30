@extends('layouts.app')
@section('title', 'Plans')

@section('content')
<section id="prices" class="bg-black">

    @php
        $currentPlanId = optional($subscription)->plan_id;
    @endphp

    <div class="max-w-screen-xl sm:px-7 px-4 py-10 lg:py-20 mx-auto">

        <div class="xl:items-center xl:-mx-8 xl:flex">

            <!-- LEFT -->
            <div class="flex flex-col items-center xl:items-start xl:mx-8">

                <h2 class="text-4xl font-medium lg:text-5xl max-w-[400px] text-white">
                    Our <span class="text-purple-500 font-bold"
                        style="font-family: 'Nothing You Could Do', cursive;">Pricing</span> Plan
                </h2>

                <div class="mt-4">
                    <span class="inline-block w-40 h-1 bg-purple-500 rounded-full"></span>
                    <span class="inline-block w-3 h-1 mx-1 bg-purple-500 rounded-full"></span>
                    <span class="inline-block w-1 h-1 bg-purple-500 rounded-full"></span>
                </div>

                <p class="text-gray-400 mt-6 max-w-sm text-center xl:text-left">
                    Choose a plan that fits your resume analysis needs and unlock AI-powered insights instantly.
                </p>

            </div>

            <!-- RIGHT -->
            <div class="flex-1 xl:mx-8">

                <div class="mt-8 space-y-8 md:-mx-4 md:flex md:items-stretch md:justify-center md:space-y-0 xl:mt-0">

                    @foreach($plans as $plan)

                    @php
                        $isCurrent = $currentPlanId == $plan->id;
                        $isFree = $plan->price == 0;
                    @endphp

                    <div class="max-w-sm mx-auto border border-gray-800 rounded-2xl md:mx-4 bg-gray-900 hover:border-purple-500 transition duration-300 flex flex-col">

                        <!-- TOP -->
                        <div class="p-6">

                            <!-- PLAN NAME -->
                            <div class="flex justify-between items-center">
                                <h2 class="text-xl font-medium text-white capitalize lg:text-2xl">
                                    {{ $plan->name }}
                                </h2>

                                @if($isCurrent)
                                    <span class="text-xs px-3 py-1 bg-green-600 text-white rounded-full">
                                        Active
                                    </span>
                                @endif
                            </div>

                            <p class="mt-4 text-gray-400">
                                @if($plan->resume_limit == -1)
                                    Unlimited resume analysis with AI-powered ATS scoring and job recommendations.
                                @else
                                    {{ $plan->resume_limit }} resume analyses with AI-powered insights and job matching.
                                @endif
                            </p>

                            <!-- PRICE -->
                            <h2 class="mt-6 text-3xl font-bold text-white">
                                PKR {{ number_format($plan->price) }}
                                <span class="text-sm font-medium text-gray-400">/plan</span>
                            </h2>

                            <p class="mt-1 text-gray-500 text-sm">
                                One time or subscription based access
                            </p>

                            <!-- BUTTON -->
                            @if($isCurrent)

                                <button disabled
                                    class="block w-full text-center px-4 py-3 mt-6 text-white bg-gray-700 rounded-full cursor-not-allowed">

                                    Current Plan

                                </button>

                            @else

                                <a href="#"
                                   class="block w-full text-center px-4 py-3 mt-6 tracking-wide text-white capitalize transform bg-purple-500 rounded-full hover:bg-purple-600 transition duration-300">

                                    @if($isFree)
                                        Start Free Plan
                                    @else
                                        Upgrade Plan
                                    @endif

                                </a>

                            @endif

                        </div>

                        <hr class="border-gray-800">

                        <!-- FEATURES -->
                        <div class="p-6">

                            <h2 class="text-lg font-medium text-white capitalize lg:text-xl">
                                What’s included:
                            </h2>

                            <div class="mt-6 space-y-4 text-sm">

                                <!-- Feature -->
                                <div class="flex items-center text-gray-300">
                                    <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                    <span class="mx-3">AI Resume Analysis</span>
                                </div>

                                <div class="flex items-center text-gray-300">
                                    <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                    <span class="mx-3">ATS Score Calculation</span>
                                </div>

                                <div class="flex items-center text-gray-300">
                                    <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                    <span class="mx-3">Skill Extraction</span>
                                </div>

                                <div class="flex items-center text-gray-300">
                                    <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                    <span class="mx-3">Job Recommendations</span>
                                </div>

                                <div class="flex items-center text-gray-300">
                                    <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                    <span class="mx-3">
                                        {{ $plan->resume_limit == -1 ? 'Unlimited Uploads' : $plan->resume_limit.' Resume Uploads' }}
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>
@endsection
