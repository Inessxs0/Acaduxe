<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('Step 3 : Enter Your Grades') }}
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .wizard-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 32px 24px 48px;
        }

        /* Progress Bar Styling */
        .progress-steps {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 48px;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: rgba(255,255,255,0.1);
            z-index: 0;
        }

        .step-item {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 44px;
            height: 44px;
            margin: 0 auto 10px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .step-circle.completed {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
            color: white;
        }

        .step-circle.active {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
            color: white;
        }

        .step-circle.pending {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.4);
        }

        .step-label {
            font-size: 12px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .step-label.completed, .step-label.active {
            color: #a78bfa;
        }

        .step-label.pending {
            color: rgba(255,255,255,0.35);
        }

        /* Form Card */
        .form-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(2px);
            border: 0.5px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 32px;
            animation: fadeInUp 0.5s cubic-bezier(0.22,1,0.36,1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 6px;
        }

        .section-subtitle {
            font-size: 13px;
            color: rgba(255,255,255,0.45);
            margin-bottom: 24px;
        }

        /* Subjects Container */
        .subjects-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 24px;
        }

        .subject-row {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 16px;
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .subject-row:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.15);
        }

        .subject-input {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
            width: 100%;
        }

        .subject-input:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .subject-input::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .subject-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
            width: 100%;
            cursor: pointer;
        }

        .subject-select:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        .subject-select option {
            background: #1e1e2a;
            color: #fff;
        }

        .btn-remove {
            background: rgba(239,68,68,0.15);
            border: none;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
            color: #f87171;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-remove:hover {
            background: rgba(239,68,68,0.3);
            color: #ef4444;
        }

        .btn-add-subject {
            background: rgba(255,255,255,0.05);
            border: 1px dashed rgba(255,255,255,0.2);
            border-radius: 40px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,0.6);
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 32px;
        }

        .btn-add-subject:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-color: #8b5cf6;
        }

        .btn-prev {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 40px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-prev:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .btn-next {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 40px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(59,130,246,0.4);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .wizard-container {
                padding: 20px 16px;
            }
            .form-card {
                padding: 20px;
            }
        }
    </style>

    <div class="wizard-container">

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step-item">
                <div class="step-circle completed">✓</div>
                <div class="step-label completed">{{ __('Personal Info') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle completed">✓</div>
                <div class="step-label completed">{{ __('Academic Info') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle active">3</div>
                <div class="step-label active">{{ __('Grades') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle pending">4</div>
                <div class="step-label pending">{{ __('Confirmation') }}</div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <div class="section-title">📚 {{ __('Your Subjects and Grades') }}</div>
            <div class="section-subtitle">{{ __('Add the subjects you study and your grades (on a scale of 0 to 20)') }}</div>

            <form method="POST" action="{{ route('student.wizard.postStep3') }}" id="grades-form">
                @csrf

                <div id="subjects-container" class="subjects-container">
                    <!-- Les matières seront ajoutées dynamiquement ici -->
                </div>

                <button type="button" id="add-subject-btn" class="btn-add-subject">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('+ Add another subject') }}
                </button>

                <div class="flex justify-between">
                    <a href="{{ route('student.wizard.step2') }}" class="btn-prev">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M19 12H5M12 5l-7 7 7 7"/>
                        </svg>
                        {{ __('Previous') }}
                    </a>
                    <button type="submit" class="btn-next">
                        {{ __('Next Step') }}
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let subjectIndex = 0;
        const container = document.getElementById('subjects-container');
        const addBtn = document.getElementById('add-subject-btn');

        // Récupérer les données existantes depuis la session
        const existingSubjects = @json(session('subjects_grades', []));

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function addSubjectRow(subjectName = '', score = '', semester = 1) {
            const row = document.createElement('div');
            row.className = 'subject-row';
            row.style.animation = `slideIn 0.3s ease`;
            row.innerHTML = `
                <div class="flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-[160px]">
                        <label class="text-xs text-white/50 block mb-1">{{ __('Subject name') }}</label>
                        <input type="text" 
                               name="subjects[${subjectIndex}][name]" 
                               value="${escapeHtml(subjectName)}"
                               placeholder="{{ __('Ex: Mathematics, Physics...') }}"
                               class="subject-input"
                               required>
                    </div>
                    <div class="w-28">
                        <label class="text-xs text-white/50 block mb-1">{{ __('Grade') }}</label>
                        <input type="number" 
                               name="subjects[${subjectIndex}][score]" 
                               value="${score}"
                               step="0.5" 
                               min="0" 
                               max="20"
                               placeholder="0-20"
                               class="subject-input"
                               required>
                    </div>
                    <div class="w-28">
                        <label class="text-xs text-white/50 block mb-1">{{ __('Semester') }}</label>
                        <select name="subjects[${subjectIndex}][semester]" class="subject-select">
                            <option value="1" ${semester == 1 ? 'selected' : ''}>{{ __('Semester 1') }}</option>
                            <option value="2" ${semester == 2 ? 'selected' : ''}>{{ __('Semester 2') }}</option>
                        </select>
                    </div>
                    <div class="flex items-center">
                        <button type="button" class="btn-remove">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
            
            // Ajouter l'événement de suppression
            row.querySelector('.btn-remove').addEventListener('click', function() {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                setTimeout(() => row.remove(), 200);
            });
            
            container.appendChild(row);
            subjectIndex++;
        }

        // Charger les données existantes ou ajouter une ligne vide
        if (existingSubjects.length > 0) {
            existingSubjects.forEach(subject => {
                addSubjectRow(subject.name, subject.score, subject.semester);
            });
        } else {
            addSubjectRow();
        }

        // Ajouter une nouvelle ligne au clic
        addBtn.addEventListener('click', function() {
            addSubjectRow();
        });
    </script>
</x-app-layout>