<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        
        <div class="bg-white dark:bg-slate-800 shadow-md rounded-lg p-6 border border-gray-100 dark:border-slate-700">
            
            <form method="POST" action="{{ route('tweets.update', $tweet) }}">
                @csrf
                @method('patch')
                
                <textarea
                    name="content"
                    rows="5"
                    class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 
                           bg-white dark:bg-slate-900 
                           text-gray-900 dark:text-white 
                           dark:border-slate-600"
                >{{ old('content', $tweet->content) }}</textarea>
                
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
                
                <div class="mt-4 flex items-center space-x-4">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                    
                    <a href="{{ route('tweets.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 font-medium transition">
                        {{ __('Cancel') }}
                    </a>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>