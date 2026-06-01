<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Assistant Personnel NutriShop') }} <i class="fa-solid fa-sparkles text-indigo-500"></i>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8 text-center">
                    @if(session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 text-left" role="alert">
                            <p class="font-bold">{{ __('Accès refusé') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ __('Trouvons le produit fait pour vous !') }}</h1>
                    <p class="text-gray-500 dark:text-gray-400 mb-8">{{ __('Répondez à quelques questions rapides et notre algorithme vous proposera le complément alimentaire le plus adapté à votre profil et vos objectifs.') }}</p>
                    
                    <form action="{{ route('advisor.recommend') }}" method="POST" class="max-w-md mx-auto text-left">
                        @csrf
                        
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                    {{ __('Vous êtes :') }}
                                </label>
                                <select name="gender" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">{{ __('Sélectionnez...') }}</option>
                                    <option value="homme">{{ __('Un homme') }}</option>
                                    <option value="femme">{{ __('Une femme') }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                    {{ __('Votre âge :') }}
                                </label>
                                <input type="number" name="age" min="1" max="120" placeholder="{{ __('ex: 25') }}" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <p class="text-xs text-gray-500 mt-1">{{ __('Interdit aux mineurs (-18 ans)') }}</p>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                {{ __('1. Quel est votre objectif principal ?') }}
                            </label>
                            <div class="space-y-3 mt-3">
                                <label class="flex items-center p-3 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <input type="radio" name="goal" value="muscle" class="text-indigo-600 focus:ring-indigo-500" required>
                                    <span class="ml-3 text-gray-900 dark:text-white"><i class="fa-solid fa-dumbbell text-indigo-500 mr-2"></i> {{ __('Prise de masse musculaire') }}</span>
                                </label>
                                <label class="flex items-center p-3 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <input type="radio" name="goal" value="energy" class="text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-3 text-gray-900 dark:text-white"><i class="fa-solid fa-bolt text-yellow-500 mr-2"></i> {{ __("Plus d'énergie au quotidien") }}</span>
                                </label>
                                <label class="flex items-center p-3 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <input type="radio" name="goal" value="health" class="text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-3 text-gray-900 dark:text-white"><i class="fa-solid fa-heart text-red-500 mr-2"></i> {{ __('Santé générale et Bien-être') }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                {{ __('2. À quelle fréquence faites-vous du sport ?') }}
                            </label>
                            <select name="activity_level" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">{{ __('Sélectionnez...') }}</option>
                                <option value="low">{{ __('Peu (0-1 fois/semaine)') }}</option>
                                <option value="medium">{{ __('Moyen (2-3 fois/semaine)') }}</option>
                                <option value="high">{{ __('Intensif (4+ fois/semaine)') }}</option>
                            </select>
                        </div>

                        <div class="mt-8 text-center">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg hover:shadow-indigo-500/30 flex justify-center items-center gap-2">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> {{ __('Analyser mon profil') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
