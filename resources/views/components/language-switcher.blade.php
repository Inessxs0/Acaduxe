<div class="flex items-center space-x-2 rtl:space-x-reverse">
    <a href="{{ route('language.switch', 'fr') }}" 
       class="px-3 py-1 text-sm font-medium rounded-md transition-colors duration-150 
              {{ app()->getLocale() == 'fr' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
        FR
    </a>
    <a href="{{ route('language.switch', 'ar') }}" 
       class="px-3 py-1 text-sm font-medium rounded-md transition-colors duration-150 
              {{ app()->getLocale() == 'ar' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
        AR
    </a>
    <a href="{{ route('language.switch', 'en') }}" 
       class="px-3 py-1 text-sm font-medium rounded-md transition-colors duration-150 
              {{ app()->getLocale() == 'en' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
        EN
    </a>
</div>