<x-admin-layout>
    <div class="mb-6">
        <a href="{{ route('admin.academic.streams') }}" class="text-blue-600">← Retour aux filières</a>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Filière : {{ $stream->name }} ({{ $stream->grade->name }})</h2>
        
        <form method="POST" action="{{ route('admin.academic.streams.assign-subjects', $stream->id) }}">
            @csrf
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
                @foreach($allSubjects as $subject)
                    <label class="flex items-center">
                        <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}" 
                            {{ in_array($subject->id, $assignedSubjectIds) ? 'checked' : '' }}>
                        <span class="ml-2">{{ $subject->name }} (coeff: {{ $subject->coefficient }})</span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md">Enregistrer</button>
        </form>
    </div>
</x-admin-layout>