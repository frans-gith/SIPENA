
@extends('layouts.app')

@section('title', 'Buat Bank Soal')
@section('page-title', 'Buat Bank Soal')

@section('content')
<div class="qb-page">

    <div class="qb-heading">
        <div>
            <a href="{{ route('guru.question-banks.index') }}" class="qb-back">
                ← Kembali ke Bank Soal
            </a>
            <h1>Buat Bank Soal</h1>
            <p>Buat kumpulan soal dan siapkan soal untuk ujian.</p>
        </div>
        <div class="qb-heading-icon">✎</div>
    </div>

    @if ($errors->any())
        <div class="qb-alert qb-alert-danger">
            <strong>Bank soal belum dapat disimpan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="qb-alert qb-alert-danger">{{ session('error') }}</div>
    @endif

    <form
        action="{{ route('guru.question-banks.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="questionBankForm"
    >
        @csrf

        <section class="qb-card">
            <div class="qb-section-heading">
                <div class="qb-section-title">
                    <span class="qb-step">01</span>
                    <div>
                        <h2>Informasi Bank Soal</h2>
                        <p>Lengkapi informasi dasar kumpulan soal.</p>
                    </div>
                </div>
            </div>

            <div class="qb-grid">
                <div class="qb-field">
                    <label>Nama Bank Soal <span>*</span></label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Contoh: Ujian Biologi Semester Ganjil"
                        value="{{ old('name') }}"
                        maxlength="150"
                        required
                    >
                    @error('name')
                        <small class="qb-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="qb-field">
                    <label>Mata Pelajaran <span>*</span></label>
                    <select name="subject_id" required>
                        <option value="">Pilih mata pelajaran</option>
                        @foreach ($subjects as $subject)
                            <option
                                value="{{ $subject->id }}"
                                {{ old('subject_id') == $subject->id ? 'selected' : '' }}
                            >
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <small class="qb-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="qb-field">
                    <label>Tingkat Kesulitan <span>*</span></label>
                    <select name="difficulty" required>
                        <option value="campuran" {{ old('difficulty', 'campuran') == 'campuran' ? 'selected' : '' }}>Campuran</option>
                        <option value="mudah" {{ old('difficulty') == 'mudah' ? 'selected' : '' }}>Mudah</option>
                        <option value="sedang" {{ old('difficulty') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="sulit" {{ old('difficulty') == 'sulit' ? 'selected' : '' }}>Sulit</option>
                    </select>
                </div>

                <div class="qb-field qb-field-full">
                    <label>Deskripsi Bank Soal</label>
                    <textarea
                        name="description"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tuliskan keterangan mengenai bank soal ini..."
                    >{{ old('description') }}</textarea>
                </div>
            </div>
        </section>

        <section class="qb-card">
            <div class="qb-section-heading">
                <div class="qb-section-title">
                    <span class="qb-step">02</span>
                    <div>
                        <h2>Masukkan Soal</h2>
                        <p>Tempelkan soal secara massal menggunakan format yang tersedia.</p>
                    </div>
                </div>
                <span class="qb-format-badge">IMPOR MASSAL</span>
            </div>

            <div class="qb-format">
                <div class="qb-format-top">
                    <div>
                        <strong>Format penulisan soal</strong>
                        <p>Pilihan jawaban boleh berjumlah 2 sampai 5.</p>
                    </div>
                    <button type="button" id="copyExample" class="qb-copy">
                        Salin contoh
                    </button>
                </div>

                <pre id="questionExample">1. Apa ibu kota Indonesia?
Jenis: PG
A. Bandung
B. Jakarta
C. Surabaya
D. Semarang
E. Yogyakarta
Kunci: B
Pembahasan: Jakarta merupakan ibu kota Indonesia.

2. Berikut yang termasuk perangkat input komputer?
Jenis: PGK
A. Keyboard
B. Mouse
C. Monitor
D. Printer
E. Scanner
Kunci: A,B,E
Pembahasan: Keyboard, mouse, dan scanner merupakan perangkat input.</pre>
            </div>

            <div class="qb-format-guide">
                <div>
                    <strong>Pilihan Ganda Biasa</strong>
                    <span>Kunci: B</span>
                    <small>Satu jawaban benar · 2 poin</small>
                </div>
                <div>
                    <strong>Pilihan Ganda Kompleks</strong>
                    <span>Kunci: A,B,D</span>
                    <small>Beberapa jawaban benar · 4 poin</small>
                </div>
            </div>

            <div class="qb-field qb-bulk-field">
                <label>Tempelkan semua soal di sini <span>*</span></label>

                <textarea
                    id="bulkQuestions"
                    rows="15"
                    placeholder="1. Tuliskan pertanyaan...
Jenis: PG
A. Pilihan pertama
B. Pilihan kedua
C. Pilihan ketiga
D. Pilihan keempat
Kunci: A

2. Pertanyaan berikutnya...
Jenis: PGK
A. Pilihan pertama
B. Pilihan kedua
C. Pilihan ketiga
D. Pilihan keempat
Kunci: A,B"
                    spellcheck="false"
                ></textarea>

                <div class="qb-equation-toolbar">
                    <button type="button" id="openEquationEditor" class="qb-equation-button">
                        <span>∑</span> Buat Equation
                    </button>
                    <span>Tambahkan rumus Matematika, Kimia, atau Fisika ke dalam pertanyaan dan pilihan jawaban.</span>
                </div>

                <div class="qb-math-guide">
                    <strong>Dukungan rumus Matematika, Kimia, dan Fisika</strong>
                    <p>
                        Gunakan <code>\( ... \)</code> untuk rumus di dalam kalimat
                        dan <code>\[ ... \]</code> untuk rumus di baris tersendiri.
                    </p>
                    <p>
                        Matematika: <code>\(\frac{a}{b}\)</code>,
                        <code>\(\sqrt{x}\)</code>,
                        <code>\(\int f(x)\,dx\)</code>.
                    </p>
                    <p>
                        Kimia: <code>\(\ce{H2SO4}\)</code>,
                        <code>\(\ce{2H2 + O2 -> 2H2O}\)</code>,
                        <code>\(\ce{Ca^{2+}}\)</code>.
                    </p>
                    <p>
                        Fisika: <code>\(\vec{F}=m\vec{a}\)</code>,
                        <code>\(E_k=\frac{1}{2}mv^2\)</code>,
                        <code>\(v=\lambda f\)</code>.
                    </p>
                    <small>
                        Rumus akan dirender pada pratinjau setelah tombol Proses dan Periksa Soal ditekan.
                    </small>
                </div>

                <div class="qb-textarea-footer">
                    <span>Gunakan nomor soal, pilihan A–E, dan Kunci.</span>
                    <span id="characterCount">0 karakter</span>
                </div>
            </div>

            <div class="qb-parse-actions">
                <button type="button" id="parseQuestions" class="qb-button qb-button-primary">
                    ⚡ Proses dan Periksa Soal
                </button>
                <span id="parseStatus" class="qb-parse-status">
                    Belum ada soal yang diproses.
                </span>
            </div>

            <div id="parseErrors" class="qb-errors" hidden></div>
        </section>

        <section class="qb-card" id="previewSection" hidden>
            <div class="qb-section-heading">
                <div class="qb-section-title">
                    <span class="qb-step">03</span>
                    <div>
                        <h2>Periksa Soal</h2>
                        <p>Periksa pertanyaan, pilihan, media, dan kunci jawaban.</p>
                    </div>
                </div>

                <div class="qb-preview-actions">
                    <button type="button" id="openStudentPreview" class="qb-student-preview-button">
                        <span>◉</span> Pratinjau sebagai Siswa
                    </button>

                    <div class="qb-total">
                        <strong id="totalQuestions">0</strong>
                        <span>Soal terdeteksi</span>
                    </div>
                </div>
            </div>

            <div class="qb-preview-list" id="questionPreview"></div>
        </section>

        <section class="qb-card">
            <div class="qb-section-heading">
                <div class="qb-section-title">
                    <span class="qb-step">04</span>
                    <div>
                        <h2>Pengaturan Soal</h2>
                        <p>Tentukan perilaku urutan soal saat digunakan dalam ujian.</p>
                    </div>
                </div>
            </div>

            <label class="qb-switch-row">
                <div>
                    <strong>Acak urutan soal</strong>
                    <p>Urutan soal akan diacak ketika ditampilkan dalam ujian.</p>
                </div>
                <input type="checkbox" name="shuffle_questions" value="1" {{ old('shuffle_questions') ? 'checked' : '' }}>
                <span class="qb-switch"></span>
            </label>

            <label class="qb-switch-row">
                <div>
                    <strong>Acak urutan pilihan jawaban</strong>
                    <p>Urutan pilihan jawaban akan diacak saat ujian berlangsung.</p>
                </div>
                <input type="checkbox" name="shuffle_options" value="1" {{ old('shuffle_options') ? 'checked' : '' }}>
                <span class="qb-switch"></span>
            </label>
        </section>

        <input type="hidden" name="questions_json" id="questionsJson">

        <div class="qb-submit-area">
            <div>
                <strong>Bank soal siap disimpan?</strong>
                <p>Pastikan semua pertanyaan dan media sudah diperiksa.</p>
            </div>
            <button type="submit" id="saveBankButton" class="qb-button qb-button-primary qb-save-button" disabled>
                Simpan Bank Soal →
            </button>
        </div>
    </form>
</div>

{{-- MODAL EQUATION EDITOR --}}
<div id="equationModal" class="qb-equation-modal" hidden>
    <div class="qb-equation-dialog" role="dialog" aria-modal="true" aria-labelledby="equationEditorTitle">

        <div class="qb-equation-header">
            <div>
                <div class="qb-equation-eyebrow">MATHEMATICS • CHEMISTRY • PHYSICS</div>
                <h3 id="equationEditorTitle">Equation Editor</h3>
                <p>Buat rumus menggunakan editor visual dan simbol khusus.</p>
            </div>

            <button
                type="button"
                id="closeEquationEditor"
                class="qb-equation-close"
                aria-label="Tutup"
            >&times;</button>
        </div>

        <div class="qb-equation-body">
            <label for="equationMathField">Rumus dan persamaan</label>

            <math-field
                id="equationMathField"
                virtual-keyboard-mode="onfocus"
            >x^2+2x+1</math-field>

            <small>
                Ketik rumus atau pilih simbol cepat berdasarkan mata pelajaran.
                Klik tombol untuk memasukkan simbol ke editor.
            </small>

            {{-- SIMBOL CEPAT MATEMATIKA, KIMIA, FISIKA --}}
            <div class="qb-symbol-categories">

                <div class="qb-symbol-group">
                    <strong>MATEMATIKA</strong>
                    <div class="qb-symbol-buttons">
                        <button type="button" data-equation="\frac{a}{b}">½ Pecahan</button>
                        <button type="button" data-equation="\sqrt{x}">√ Akar</button>
                        <button type="button" data-equation="\int_{a}^{b} f(x)\,dx">∫ Integral</button>
                        <button type="button" data-equation="\lim_{x\to 0}">lim Limit</button>
                        <button type="button" data-equation="\sum_{i=1}^{n}">Σ Sigma</button>
                        <button type="button" data-equation="\begin{pmatrix}a&b\\c&d\end{pmatrix}">Matriks</button>
                        <button type="button" data-equation="\frac{dy}{dx}">Turunan</button>
                        <button type="button" data-equation="\theta">θ Theta</button>
                    </div>
                </div>

                <div class="qb-symbol-group">
                    <strong>KIMIA</strong>
                    <div class="qb-symbol-buttons">
                        <button type="button" data-equation="\ce{2H2 + O2 -> 2H2O}">H₂O Reaksi</button>
                        <button type="button" data-equation="\ce{Ca^{2+} + CO3^{2-} -> CaCO3}">Ion</button>
                        <button type="button" data-equation="\ce{N2 + 3H2 <=> 2NH3}">Kesetimbangan</button>
                        <button type="button" data-equation="{}^{14}_{6}\mathrm{C}">Isotop</button>
                        <button type="button" data-equation="\ce{H2SO4}">H₂SO₄</button>
                        <button type="button" data-equation="\ce{Na+ + Cl- -> NaCl}">NaCl</button>
                        <button type="button" data-equation="\ce{H+}">Ion H⁺</button>
                        <button type="button" data-equation="\Delta">Δ Reaksi</button>
                    </div>
                </div>

                <div class="qb-symbol-group">
                    <strong>FISIKA</strong>
                    <div class="qb-symbol-buttons">
                        <button type="button" data-equation="\vec{F}=m\vec{a}">Vektor</button>
                        <button type="button" data-equation="E_k=\frac{1}{2}mv^2">Energi</button>
                        <button type="button" data-equation="V=IR">Listrik</button>
                        <button type="button" data-equation="v=\lambda f">Gelombang</button>
                        <button type="button" data-equation="\omega=2\pi f">Omega</button>
                        <button type="button" data-equation="9.8\,\mathrm{m/s^2}">Percepatan</button>
                        <button type="button" data-equation="F=k\frac{|q_1q_2|}{r^2}">Coulomb</button>
                        <button type="button" data-equation="P=\frac{W}{t}">Daya</button>
                    </div>
                </div>

            </div>

            <div class="qb-equation-preview">
                <span>PRATINJAU RUMUS</span>
                <div id="equationLivePreview">\(x^2+2x+1\)</div>
            </div>
        </div>

        <div class="qb-equation-footer">
            <button type="button" id="cancelEquationEditor" class="qb-equation-cancel">
                Batal
            </button>

            <button type="button" id="insertEquation" class="qb-equation-insert">
                Masukkan ke Soal →
            </button>
        </div>
    </div>
</div>

{{-- MODAL PRATINJAU TAMPILAN SISWA --}}
<div id="studentPreviewModal" class="qb-student-modal" hidden>
    <div class="qb-student-dialog" role="dialog" aria-modal="true" aria-labelledby="studentPreviewTitle">

        <div class="qb-student-header">
            <div class="qb-student-brand">
                <div class="qb-student-brand-icon">S</div>
                <div>
                    <strong id="studentPreviewTitle">Pratinjau Ujian</strong>
                    <span>SIMULASI TAMPILAN SISWA</span>
                </div>
            </div>

            <button type="button" id="closeStudentPreview" class="qb-student-close" aria-label="Tutup">
                &times;
            </button>
        </div>

        <div class="qb-student-notice">
            <span>ⓘ</span>
            <div>
                <strong>Mode simulasi siswa</strong>
                <p>Jawaban yang dipilih di sini tidak disimpan dan tidak dikirim ke server.</p>
            </div>
        </div>

        <div class="qb-student-exam-info">
            <div>
                <span>MATA PELAJARAN</span>
                <strong id="studentPreviewSubject">Belum dipilih</strong>
            </div>
            <div>
                <span>NAMA BANK SOAL</span>
                <strong id="studentPreviewBankName">Pratinjau Bank Soal</strong>
            </div>
        </div>

        <div class="qb-student-progress">
            <div class="qb-student-progress-text">
                <span id="studentProgressLabel">Soal 1 dari 1</span>
                <span id="studentAnsweredLabel">0 dijawab</span>
            </div>
            <div class="qb-student-progress-track">
                <div id="studentProgressBar"></div>
            </div>
        </div>

        <div class="qb-student-content">
            <aside class="qb-student-sidebar">
                <div class="qb-student-sidebar-heading">
                    <strong>Navigasi Soal</strong>
                    <span id="studentNavigationTotal">0 soal</span>
                </div>

                <div id="studentQuestionNavigation" class="qb-student-navigation"></div>

                <div class="qb-student-legend">
                    <div><span class="legend-current"></span> Sedang dibuka</div>
                    <div><span class="legend-answered"></span> Sudah dijawab</div>
                    <div><span class="legend-empty"></span> Belum dijawab</div>
                </div>
            </aside>

            <main class="qb-student-main">
                <div class="qb-student-question-top">
                    <span id="studentQuestionNumber">SOAL 1</span>
                    <span id="studentQuestionType">PILIHAN GANDA</span>
                </div>

                <div id="studentQuestionText" class="qb-student-question-text"></div>

                <div id="studentQuestionMedia" class="qb-student-question-media" hidden></div>

                <div id="studentAnswerInstruction" class="qb-student-instruction">
                    Pilih satu jawaban yang paling tepat.
                </div>

                <div id="studentQuestionOptions" class="qb-student-options"></div>

                <div class="qb-student-navigation-actions">
                    <button type="button" id="studentPreviousQuestion" class="qb-student-prev">
                        ← Sebelumnya
                    </button>

                    <button type="button" id="studentNextQuestion" class="qb-student-next">
                        Berikutnya →
                    </button>
                </div>
            </main>
        </div>

        <div class="qb-student-footer">
            <div>
                <strong id="studentFooterAnswered">0 dari 0 soal dijawab</strong>
                <span>Periksa kembali jawaban sebelum menutup simulasi.</span>
            </div>

            <button type="button" id="finishStudentPreview" class="qb-student-finish">
                Selesai Pratinjau
            </button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.qb-page{max-width:1120px;margin:0 auto;padding-bottom:30px;color:#172033}
.qb-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:27px}
.qb-back{display:inline-flex;margin-bottom:12px;color:#64748b;font-size:13px;text-decoration:none}
.qb-heading h1{margin:0;font-size:27px;font-weight:750;letter-spacing:-.7px}
.qb-heading p{margin:7px 0 0;color:#8490a2;font-size:14px}
.qb-heading-icon{display:grid;place-items:center;width:49px;height:49px;border-radius:14px;background:#eaf1ff;color:#315fbd;font-size:24px}
.qb-card{padding:25px;margin-bottom:20px;border:1px solid #e8ecf2;border-radius:13px;background:#fff;box-shadow:0 3px 12px rgba(20,35,60,.025)}
.qb-section-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:23px}
.qb-section-title{display:flex;align-items:flex-start;gap:11px}
.qb-section-title h2{margin:2px 0 5px;font-size:17px;font-weight:750}
.qb-section-title p{margin:0;color:#8993a3;font-size:12px;line-height:1.6}
.qb-step{display:grid;place-items:center;width:29px;height:29px;flex-shrink:0;border-radius:8px;background:#edf3ff;color:#315fbd;font-size:12px;font-weight:800}
.qb-grid{display:grid;grid-template-columns:1fr 1fr;gap:19px}
.qb-field{display:flex;flex-direction:column;gap:8px}
.qb-field-full{grid-column:1/-1}
.qb-field label{color:#344054;font-size:13px;font-weight:650}
.qb-field label span{color:#df5555}
.qb-field input,.qb-field select,.qb-field textarea{box-sizing:border-box;width:100%;padding:12px 13px;border:1px solid #dfe4ec;border-radius:8px;outline:none;background:#fff;color:#253247;font-family:inherit;font-size:13px}
.qb-field input:focus,.qb-field select:focus,.qb-field textarea:focus{border-color:#7195df;box-shadow:0 0 0 3px #edf3ff}
.qb-field textarea{resize:vertical;line-height:1.7}
.qb-error{color:#d94848;font-size:12px}
.qb-alert{padding:15px 18px;margin-bottom:20px;border-radius:9px;font-size:13px}
.qb-alert-danger{border:1px solid #f3d0ce;background:#fff4f3;color:#a83232}
.qb-format{overflow:hidden;margin-bottom:15px;border:1px solid #e5eaf1;border-radius:9px;background:#f8fafc}
.qb-format-top{display:flex;justify-content:space-between;align-items:center;padding:12px 15px;border-bottom:1px solid #e5eaf1}
.qb-format-top strong{font-size:12px}
.qb-format-top p{margin:4px 0 0;color:#8993a3;font-size:11px}
.qb-copy{padding:7px 10px;border:0;border-radius:6px;background:#edf3ff;color:#315fbd;font-size:12px;font-weight:700;cursor:pointer}
.qb-format pre{padding:15px;margin:0;color:#475569;font-family:Consolas,monospace;font-size:12px;line-height:1.8;white-space:pre-wrap}
.qb-format-badge{padding:7px 10px;border-radius:20px;background:#edf3ff;color:#315fbd;font-size:11px;font-weight:700}
.qb-format-guide{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:22px}
.qb-format-guide>div{display:flex;flex-direction:column;gap:6px;padding:13px;border:1px solid #e5eaf1;border-radius:9px;background:#fafcff}
.qb-format-guide strong{color:#344054;font-size:12px}
.qb-format-guide span{color:#315fbd;font-family:Consolas,monospace;font-size:13px;font-weight:800}
.qb-format-guide small{color:#8993a3;font-size:11px}
.qb-bulk-field textarea{min-height:230px;font-family:Consolas,monospace}
.qb-math-guide{padding:12px 14px;margin-top:12px;border:1px solid #dbe7fb;border-radius:8px;background:#f5f8ff}
.qb-math-guide strong{display:block;color:#315fbd;font-size:12px}
.qb-math-guide p{margin:6px 0;color:#526075;font-size:12px;line-height:1.7}
.qb-math-guide code{padding:2px 5px;border-radius:4px;background:#e8eefb;color:#234d9b;font-family:Consolas,monospace}
.qb-math-guide small{color:#8993a3;font-size:11px;line-height:1.6}
.qb-math-content{max-width:100%;overflow-x:auto;overflow-y:hidden}
.qb-math-content mjx-container{max-width:100%;overflow-x:auto;overflow-y:hidden}
.qb-equation-toolbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:12px}
.qb-equation-toolbar>span{color:#8993a3;font-size:11px}
.qb-equation-button{display:inline-flex;align-items:center;gap:8px;padding:10px 15px;border:1px solid #cbdaf5;border-radius:8px;background:#edf3ff;color:#2859ad;font-family:inherit;font-size:12px;font-weight:750;cursor:pointer;transition:.2s}
.qb-equation-button:hover{background:#dfeaff;transform:translateY(-1px)}
.qb-equation-button span{font-size:19px}
.qb-textarea-footer{display:flex;justify-content:space-between;gap:10px;color:#98a1af;font-size:11px}
.qb-parse-actions{display:flex;align-items:center;gap:15px;flex-wrap:wrap;margin-top:20px}
.qb-button{padding:12px 18px;border:0;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;transition:.2s}
.qb-button-primary{background:#2859ad;color:#fff}
.qb-button-primary:hover{transform:translateY(-1px);background:#1e478e}
.qb-button:disabled{opacity:.4;cursor:not-allowed;transform:none}
.qb-parse-status{color:#8490a2;font-size:12px}
.qb-errors{padding:14px;margin-top:17px;border:1px solid #f6d4d1;border-radius:8px;background:#fff4f3;color:#b53d35;font-size:12px;line-height:1.8;overflow-wrap:anywhere}
.qb-errors ul{padding-left:18px;margin:5px 0 0}
.qb-preview-list{display:flex;flex-direction:column;gap:15px}
.qb-question{padding:18px;border:1px solid #e8ecf2;border-radius:10px;background:#fff}
.qb-question-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:13px}
.qb-question-number{color:#315fbd;font-size:12px;font-weight:800}
.qb-question-count{color:#8993a3;font-size:11px}
.qb-question-text{margin-bottom:13px;color:#253247;font-size:14px;font-weight:600;line-height:1.7;white-space:pre-wrap}
.qb-option{display:flex;align-items:flex-start;gap:10px;padding:10px 12px;margin-top:7px;border:1px solid #edf0f4;border-radius:7px;color:#526075;font-size:12px;line-height:1.6}
.qb-option.correct{border-color:#c8ebd3;background:#effaf3;color:#237647}
.qb-option-label{min-width:18px;font-weight:800}
.qb-answer{margin-top:12px;color:#237647;font-size:11px;font-weight:700}
.qb-explanation{margin-top:8px;color:#788496;font-size:12px;line-height:1.6;white-space:pre-wrap}
.qb-media{padding-top:16px;margin-top:17px;border-top:1px dashed #e2e7ef}
.qb-media-header{margin-bottom:10px}
.qb-media-header strong{display:block;color:#344054;font-size:12px}
.qb-media-header small{display:block;margin-top:4px;color:#8993a3;font-size:11px}
.qb-upload-area{display:flex;align-items:center;gap:13px;padding:15px;border:1px dashed #b9c8e1;border-radius:9px;background:#fafcff}
.qb-upload-icon{display:grid;place-items:center;width:43px;height:43px;flex-shrink:0;border-radius:10px;background:#eaf1ff;color:#315fbd;font-size:21px}
.qb-upload-text{min-width:0;flex:1}
.qb-upload-text strong{display:block;color:#344054;font-size:12px}
.qb-upload-text small{display:block;margin-top:4px;color:#8993a3;font-size:10px}
.qb-file-input{max-width:260px;color:#64748b;font-size:11px}
.qb-file-preview{display:none;padding:12px;margin-top:12px;border:1px solid #e5eaf1;border-radius:9px;background:#fafcff}
.qb-file-preview.active{display:block}
.qb-file-preview img{display:block;max-width:100%;max-height:280px;margin:0 auto;border-radius:7px;object-fit:contain}
.qb-file-preview video{display:block;width:100%;max-height:300px;border-radius:7px;background:#111827}
.qb-file-name{margin-top:9px;color:#64748b;font-size:11px;text-align:center;overflow-wrap:anywhere}
.qb-switch-row{position:relative;display:flex;justify-content:space-between;align-items:center;padding:15px 0;border-top:1px solid #f0f2f6;cursor:pointer}
.qb-switch-row strong{font-size:13px}
.qb-switch-row p{margin:5px 0 0;color:#8993a3;font-size:11px}
.qb-switch-row input{position:absolute;opacity:0}
.qb-switch{position:relative;width:39px;height:22px;flex-shrink:0;border-radius:20px;background:#cbd2dd;transition:.2s}
.qb-switch:after{position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%;background:#fff;content:"";transition:.2s}
.qb-switch-row input:checked+.qb-switch{background:#315fbd}
.qb-switch-row input:checked+.qb-switch:after{transform:translateX(17px)}
.qb-submit-area{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:20px 0 35px}
.qb-submit-area strong{font-size:14px}
.qb-submit-area p{margin:5px 0 0;color:#8993a3;font-size:12px}
.qb-save-button{min-width:190px}
.qb-total{display:flex;flex-direction:column;align-items:center;padding:9px 13px;border-radius:9px;background:#edf3ff;color:#315fbd}
.qb-total strong{font-size:20px}
.qb-total span{font-size:10px}

/* EQUATION EDITOR MODAL */
.qb-equation-modal[hidden]{display:none!important}
.qb-equation-modal{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,.68);backdrop-filter:blur(4px)}
.qb-equation-dialog{width:100%;max-width:680px;max-height:92vh;overflow-y:auto;border:1px solid #e8ecf2;border-radius:16px;background:#fff;box-shadow:0 25px 80px rgba(0,0,0,.24);animation:qbModalIn .2s ease}
@keyframes qbModalIn{from{opacity:0;transform:translateY(12px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.qb-equation-header{display:flex;justify-content:space-between;align-items:flex-start;padding:22px 24px;border-bottom:1px solid #edf0f5}
.qb-equation-eyebrow{margin-bottom:7px;color:#315fbd;font-size:9px;font-weight:800;letter-spacing:1.5px}
.qb-equation-header h3{margin:0;color:#172033;font-size:19px;font-weight:800}
.qb-equation-header p{margin:6px 0 0;color:#8490a2;font-size:12px}
.qb-equation-close{display:grid;place-items:center;width:34px;height:34px;border:0;border-radius:8px;background:#f1f5f9;color:#64748b;font-size:25px;cursor:pointer}
.qb-equation-close:hover{background:#e2e8f0}
.qb-equation-body{padding:24px}
.qb-equation-body>label{display:block;margin-bottom:10px;color:#344054;font-size:13px;font-weight:750}
#equationMathField{display:block;box-sizing:border-box;width:100%;min-height:110px;padding:18px;border:1px solid #dce4ef;border-radius:10px;background:#fafcff;font-size:27px;--selection-background-color:#dce9ff;--contains-highlight-background-color:#eff5ff}
.qb-equation-body>small{display:block;margin-top:10px;color:#8993a3;font-size:11px;line-height:1.6}

/* KATEGORI SIMBOL */
.qb-symbol-categories{display:flex;flex-direction:column;gap:15px;margin-top:20px}
.qb-symbol-group{padding:13px;border:1px solid #e5eaf1;border-radius:9px;background:#fafcff}
.qb-symbol-group>strong{display:block;margin-bottom:10px;color:#315fbd;font-size:10px;font-weight:800;letter-spacing:1px}
.qb-symbol-buttons{display:flex;flex-wrap:wrap;gap:8px}
.qb-symbol-buttons button{padding:8px 11px;border:1px solid #dce5f2;border-radius:7px;background:#fff;color:#344054;font-family:inherit;font-size:11px;font-weight:650;cursor:pointer;transition:.2s}
.qb-symbol-buttons button:hover{border-color:#7195df;background:#edf3ff;color:#2859ad;transform:translateY(-1px)}
.qb-equation-preview{padding:14px;margin-top:20px;border:1px solid #e5eaf1;border-radius:9px;background:#fafcff}
.qb-equation-preview>span{display:block;margin-bottom:12px;color:#8993a3;font-size:9px;font-weight:800;letter-spacing:1px}
#equationLivePreview{min-height:35px;color:#253247;font-size:20px;text-align:center;overflow-x:auto}
.qb-equation-footer{display:flex;justify-content:flex-end;gap:10px;padding:16px 24px;border-top:1px solid #edf0f5}
.qb-equation-cancel,.qb-equation-insert{padding:11px 17px;border:0;border-radius:8px;font-family:inherit;font-size:12px;font-weight:750;cursor:pointer;transition:.2s}
.qb-equation-cancel{background:#f1f5f9;color:#475569}
.qb-equation-cancel:hover{background:#e2e8f0}
.qb-equation-insert{background:#2859ad;color:#fff}
.qb-equation-insert:hover{background:#1e478e}
body.qb-modal-open{overflow:hidden}

/* TOMBOL PRATINJAU SISWA */
.qb-preview-actions{display:flex;align-items:center;gap:12px}
.qb-student-preview-button{display:inline-flex;align-items:center;gap:8px;padding:10px 13px;border:1px solid #cbdaf5;border-radius:8px;background:#edf3ff;color:#2859ad;font-family:inherit;font-size:11px;font-weight:750;cursor:pointer;transition:.2s}
.qb-student-preview-button:hover{background:#dfeaff;transform:translateY(-1px)}
.qb-student-preview-button span{font-size:16px}

/* MODAL PRATINJAU SISWA */
.qb-student-modal[hidden]{display:none!important}
.qb-student-modal{position:fixed;inset:0;z-index:100000;display:flex;align-items:center;justify-content:center;padding:18px;background:rgba(10,18,34,.76);backdrop-filter:blur(5px)}
.qb-student-dialog{display:flex;flex-direction:column;width:100%;max-width:1120px;max-height:94vh;overflow:hidden;border:1px solid #e3e9f2;border-radius:15px;background:#f6f8fc;box-shadow:0 25px 90px rgba(0,0,0,.3);animation:qbModalIn .2s ease}
.qb-student-header{display:flex;justify-content:space-between;align-items:center;padding:17px 22px;border-bottom:1px solid #e9edf3;background:#fff}
.qb-student-brand{display:flex;align-items:center;gap:11px}
.qb-student-brand-icon{display:grid;place-items:center;width:39px;height:39px;border-radius:10px;background:#2859ad;color:#fff;font-size:19px;font-weight:850}
.qb-student-brand strong{display:block;color:#172033;font-size:14px;font-weight:800}
.qb-student-brand span{display:block;margin-top:4px;color:#8993a3;font-size:9px;font-weight:800;letter-spacing:1px}
.qb-student-close{display:grid;place-items:center;width:35px;height:35px;border:0;border-radius:8px;background:#f1f5f9;color:#64748b;font-size:25px;cursor:pointer}
.qb-student-close:hover{background:#e2e8f0}
.qb-student-notice{display:flex;align-items:flex-start;gap:11px;padding:12px 20px;border-bottom:1px solid #f1e3c5;background:#fff9ed;color:#8b641e}
.qb-student-notice>span{font-size:18px}
.qb-student-notice strong{display:block;font-size:11px}
.qb-student-notice p{margin:4px 0 0;color:#9a7a43;font-size:10px;line-height:1.5}
.qb-student-exam-info{display:grid;grid-template-columns:1fr 1fr;gap:15px;padding:15px 22px;border-bottom:1px solid #e9edf3;background:#fff}
.qb-student-exam-info span{display:block;margin-bottom:5px;color:#9aa3b1;font-size:9px;font-weight:800;letter-spacing:.8px}
.qb-student-exam-info strong{display:block;color:#344054;font-size:12px;font-weight:750;overflow-wrap:anywhere}
.qb-student-progress{padding:13px 22px;background:#fff}
.qb-student-progress-text{display:flex;justify-content:space-between;margin-bottom:8px;color:#64748b;font-size:10px;font-weight:700}
.qb-student-progress-track{height:6px;overflow:hidden;border-radius:20px;background:#e9edf3}
#studentProgressBar{width:0;height:100%;border-radius:20px;background:#315fbd;transition:width .2s}
.qb-student-content{display:grid;grid-template-columns:215px minmax(0,1fr);gap:16px;min-height:0;flex:1;padding:17px 20px;overflow-y:auto}
.qb-student-sidebar{align-self:start;padding:14px;border:1px solid #e6eaf1;border-radius:10px;background:#fff}
.qb-student-sidebar-heading{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:13px}
.qb-student-sidebar-heading strong{color:#344054;font-size:11px}
.qb-student-sidebar-heading span{color:#98a1af;font-size:9px}
.qb-student-navigation{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:7px}
.qb-student-nav-item{display:grid;place-items:center;aspect-ratio:1;border:1px solid #e5eaf1;border-radius:7px;background:#fff;color:#64748b;font-size:10px;font-weight:750;cursor:pointer;transition:.15s}
.qb-student-nav-item:hover{border-color:#9db5e7;background:#f4f7ff}
.qb-student-nav-item.current{border-color:#315fbd;background:#315fbd;color:#fff}
.qb-student-nav-item.answered:not(.current){border-color:#b9e3c8;background:#effaf3;color:#237647}
.qb-student-legend{display:flex;flex-direction:column;gap:8px;padding-top:14px;margin-top:14px;border-top:1px solid #edf0f5}
.qb-student-legend div{display:flex;align-items:center;gap:7px;color:#8993a3;font-size:9px}
.qb-student-legend span{width:9px;height:9px;border:1px solid #d8dee8;border-radius:3px;background:#fff}
.qb-student-legend .legend-current{border-color:#315fbd;background:#315fbd}
.qb-student-legend .legend-answered{border-color:#b9e3c8;background:#effaf3}
.qb-student-main{min-width:0;padding:22px;border:1px solid #e6eaf1;border-radius:10px;background:#fff}
.qb-student-question-top{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:19px}
.qb-student-question-top span:first-child{color:#315fbd;font-size:11px;font-weight:850;letter-spacing:.5px}
.qb-student-question-top span:last-child{padding:6px 9px;border-radius:6px;background:#edf3ff;color:#315fbd;font-size:9px;font-weight:800}
.qb-student-question-text{margin-bottom:20px;color:#253247;font-size:15px;font-weight:600;line-height:1.9;white-space:pre-wrap;overflow-wrap:anywhere}
.qb-student-question-media{margin-bottom:18px;padding:10px;border:1px solid #edf0f5;border-radius:9px;background:#fafcff}
.qb-student-question-media img{display:block;max-width:100%;max-height:300px;margin:0 auto;border-radius:6px;object-fit:contain}
.qb-student-question-media video{display:block;width:100%;max-height:320px;border-radius:6px;background:#111827}
.qb-student-instruction{margin-bottom:12px;color:#8993a3;font-size:10px}
.qb-student-options{display:flex;flex-direction:column;gap:9px}
.qb-student-option{display:flex;align-items:flex-start;gap:12px;padding:13px 14px;border:1px solid #e7ebf1;border-radius:8px;background:#fff;color:#475569;font-size:12px;line-height:1.7;cursor:pointer;transition:.15s}
.qb-student-option:hover{border-color:#a9bee8;background:#f8faff}
.qb-student-option.selected{border-color:#6f92d5;background:#eff4ff;color:#234d9b}
.qb-student-option input{width:16px;height:16px;flex-shrink:0;margin:2px 0 0;accent-color:#315fbd}
.qb-student-option-label{display:grid;place-items:center;width:23px;height:23px;flex-shrink:0;border:1px solid #e3e8ef;border-radius:6px;background:#f8fafc;color:#526075;font-size:10px;font-weight:850}
.qb-student-option.selected .qb-student-option-label{border-color:#b8cbed;background:#dce8ff;color:#2859ad}
.qb-student-option-text{min-width:0;flex:1;overflow-wrap:anywhere}
.qb-student-navigation-actions{display:flex;justify-content:space-between;gap:12px;padding-top:22px;margin-top:22px;border-top:1px solid #edf0f5}
.qb-student-prev,.qb-student-next{padding:10px 15px;border:1px solid #dce3ed;border-radius:8px;background:#fff;color:#526075;font-family:inherit;font-size:11px;font-weight:750;cursor:pointer}
.qb-student-prev:hover,.qb-student-next:hover{border-color:#9db5e7;background:#f4f7ff;color:#2859ad}
.qb-student-prev:disabled,.qb-student-next:disabled{opacity:.35;cursor:not-allowed}
.qb-student-next{border-color:#2859ad;background:#2859ad;color:#fff}
.qb-student-next:hover{border-color:#1e478e;background:#1e478e;color:#fff}
.qb-student-footer{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:14px 22px;border-top:1px solid #e9edf3;background:#fff}
.qb-student-footer strong{display:block;color:#344054;font-size:11px}
.qb-student-footer span{display:block;margin-top:4px;color:#98a1af;font-size:9px}
.qb-student-finish{padding:10px 15px;border:0;border-radius:8px;background:#f1f5f9;color:#475569;font-family:inherit;font-size:11px;font-weight:750;cursor:pointer}
.qb-student-finish:hover{background:#e2e8f0}
.qb-student-options mjx-container,.qb-student-question-text mjx-container{max-width:100%;overflow-x:auto;overflow-y:hidden}

@media(max-width:700px){
    .qb-card{padding:17px}
    .qb-grid{grid-template-columns:1fr}
    .qb-field-full{grid-column:auto}
    .qb-submit-area{align-items:flex-start;flex-direction:column}
    .qb-heading h1{font-size:22px}
    .qb-upload-area{align-items:flex-start;flex-wrap:wrap}
    .qb-file-input{width:100%;max-width:100%}
    .qb-section-heading{align-items:flex-start;gap:12px}
    .qb-format-guide{grid-template-columns:1fr}
    .qb-equation-dialog{max-height:90vh}
    .qb-equation-header,.qb-equation-body{padding:18px}
    .qb-equation-footer{flex-direction:column-reverse;padding:15px 18px}
    .qb-equation-footer button{width:100%}
    #equationMathField{font-size:22px}
    .qb-symbol-buttons button{flex:1 1 auto}
    .qb-preview-actions{align-items:flex-end;flex-direction:column}
    .qb-student-preview-button{font-size:10px;padding:9px}
    .qb-student-modal{padding:7px}
    .qb-student-dialog{max-height:97vh;border-radius:11px}
    .qb-student-header{padding:12px 14px}
    .qb-student-notice{padding:10px 14px}
    .qb-student-exam-info{padding:12px 14px;gap:10px}
    .qb-student-progress{padding:11px 14px}
    .qb-student-content{grid-template-columns:1fr;gap:11px;padding:10px;overflow-y:auto}
    .qb-student-sidebar{padding:10px}
    .qb-student-navigation{grid-template-columns:repeat(8,minmax(0,1fr))}
    .qb-student-nav-item{font-size:9px}
    .qb-student-legend{flex-direction:row;flex-wrap:wrap;gap:10px}
    .qb-student-main{padding:15px}
    .qb-student-question-text{font-size:13px}
    .qb-student-footer{padding:11px 13px}
    .qb-student-footer span{max-width:190px;line-height:1.5}
    .qb-student-finish{padding:9px 11px;font-size:10px}
}
</style>
@endpush

@push('scripts')

{{-- KONFIGURASI MATHJAX DENGAN DUKUNGAN mhchem --}}
<script>
window.MathJax = {
    loader: {
        load: ['[tex]/mhchem']
    },
    tex: {
        packages: {'[+]': ['mhchem']},
        inlineMath: [['\\(', '\\)'], ['$','$']],
        displayMath: [['\\[', '\\]'], ['$$', '$$']],
        processEscapes: true
    },
    options: {
        skipHtmlTags: [
            'script',
            'noscript',
            'style',
            'textarea',
            'pre',
            'code'
        ]
    },
    chtml: {
        scale: 1,
        matchFontHeight: false
    },
    startup: {
        typeset: false
    }
};
</script>

<script defer id="MathJax-script"
    src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js"></script>

{{-- MATHLIVE UNTUK EDITOR RUMUS --}}
<script defer src="https://unpkg.com/mathlive"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('bulkQuestions');
    const parseButton = document.getElementById('parseQuestions');
    const preview = document.getElementById('questionPreview');
    const previewSection = document.getElementById('previewSection');
    const hiddenInput = document.getElementById('questionsJson');
    const saveButton = document.getElementById('saveBankButton');
    const errorsBox = document.getElementById('parseErrors');
    const status = document.getElementById('parseStatus');
    const form = document.getElementById('questionBankForm');

    let parsedQuestions = [];
    let equationSelectionStart = 0;
    let equationSelectionEnd = 0;

    /*
     * EQUATION EDITOR
     */
    const equationModal = document.getElementById('equationModal');
    const equationField = document.getElementById('equationMathField');
    const equationPreview = document.getElementById('equationLivePreview');
    const openEquationButton = document.getElementById('openEquationEditor');
    const closeEquationButton = document.getElementById('closeEquationEditor');
    const cancelEquationButton = document.getElementById('cancelEquationEditor');
    const insertEquationButton = document.getElementById('insertEquation');

    function renderEquationLivePreview() {
        if (!equationField || !equationPreview) return;

        const latex = equationField.value.trim();

        equationPreview.textContent = latex
            ? '\\(' + latex + '\\)'
            : 'Belum ada rumus';

        if (window.MathJax && window.MathJax.typesetPromise) {
            if (window.MathJax.typesetClear) {
                window.MathJax.typesetClear([equationPreview]);
            }

            window.MathJax.typesetPromise([equationPreview]).catch(function (error) {
                console.error('Gagal merender pratinjau rumus:', error);
            });
        }
    }

    function openEquationEditor() {
        equationSelectionStart = textarea.selectionStart;
        equationSelectionEnd = textarea.selectionEnd;

        equationModal.hidden = false;
        document.body.classList.add('qb-modal-open');

        setTimeout(function () {
            equationField.focus();
            renderEquationLivePreview();
        }, 100);
    }

    function closeEquationEditor() {
        equationModal.hidden = true;
        document.body.classList.remove('qb-modal-open');
        textarea.focus();
    }

    openEquationButton.addEventListener('click', openEquationEditor);
    closeEquationButton.addEventListener('click', closeEquationEditor);
    cancelEquationButton.addEventListener('click', closeEquationEditor);

    equationModal.addEventListener('click', function (event) {
        if (event.target === equationModal) {
            closeEquationEditor();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !equationModal.hidden) {
            closeEquationEditor();
        }

        if (
            (event.ctrlKey || event.metaKey) &&
            event.key === 'Enter' &&
            !equationModal.hidden
        ) {
            event.preventDefault();
            insertEquationButton.click();
        }
    });

    equationField.addEventListener('input', renderEquationLivePreview);

    /*
     * TOMBOL SIMBOL CEPAT
     * MATEMATIKA, KIMIA, DAN FISIKA
     */
    document.querySelectorAll('[data-equation]').forEach(function (button) {
        button.addEventListener('click', function () {
            const latex = this.getAttribute('data-equation');

            equationField.focus();

            try {
                if (typeof equationField.insert === 'function') {
                    equationField.insert(latex);
                } else {
                    equationField.value += latex;
                }
            } catch (error) {
                equationField.value += latex;
                console.error('Gagal memasukkan simbol:', error);
            }

            renderEquationLivePreview();
        });
    });

    /*
     * MASUKKAN EQUATION KE TEXTAREA
     */
    insertEquationButton.addEventListener('click', function () {
        const latex = equationField.value.trim();

        if (!latex) {
            alert('Silakan buat rumus terlebih dahulu.');
            equationField.focus();
            return;
        }

        const equation = '\\(' + latex + '\\)';

        textarea.focus();

        textarea.setRangeText(
            equation,
            equationSelectionStart,
            equationSelectionEnd,
            'end'
        );

        textarea.dispatchEvent(new Event('input', { bubbles: true }));

        closeEquationEditor();
    });

    /*
     * SALIN CONTOH SOAL
     */
    document.getElementById('copyExample').addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(
                document.getElementById('questionExample').textContent
            );

            this.textContent = 'Tersalin ✓';

            setTimeout(() => {
                this.textContent = 'Salin contoh';
            }, 2000);
        } catch (error) {
            alert('Browser tidak mengizinkan penyalinan otomatis.');
        }
    });

    /*
     * PERUBAHAN INPUT SOAL
     */
    textarea.addEventListener('input', function () {
        document.getElementById('characterCount').textContent =
            this.value.length.toLocaleString('id-ID') + ' karakter';

        parsedQuestions = [];
        hiddenInput.value = '';
        saveButton.disabled = true;
        previewSection.hidden = true;
        errorsBox.hidden = true;
        status.textContent = 'Soal berubah. Silakan proses kembali.';
    });

    /*
     * ESCAPE HTML
     */
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    /*
     * NORMALISASI TIPE SOAL
     */
    function normalizeType(value) {
        const normalized = value.toUpperCase().trim().replace(/\s+/g, ' ');

        if (
            normalized === 'PGK' ||
            normalized === 'PILIHAN GANDA KOMPLEKS'
        ) {
            return 'pilihan_ganda_kompleks';
        }

        if (
            normalized === 'PG' ||
            normalized === 'PILIHAN GANDA'
        ) {
            return 'pilihan_ganda';
        }

        return null;
    }

    function detectInlineType(text) {
        const match = text.match(
            /\s+Jenis\s*:\s*(PGK|PG|PILIHAN\s+GANDA\s+KOMPLEKS|PILIHAN\s+GANDA)\s*$/i
        );

        if (!match) {
            return { text: text, type: null };
        }

        return {
            text: text.slice(0, match.index).trim(),
            type: normalizeType(match[1])
        };
    }

    /*
     * PARSER SOAL
     */
    function parseBulkQuestions(source) {
        const lines = source.replace(/\r/g, '').split('\n');
        const questions = [];

        let current = null;
        let section = 'question';

        function finishCurrent() {
            if (current) {
                questions.push(current);
                current = null;
            }
        }

        lines.forEach(function (rawLine) {
            const line = rawLine.trim();

            if (!line) return;

            const questionStart = line.match(/^(\d+)[.)-]\s+(.+)$/);

            if (questionStart) {
                const detected = detectInlineType(questionStart[2]);

                finishCurrent();

                current = {
                    number: Number(questionStart[1]),
                    question_text: detected.text,
                    options: [],
                    answers: [],
                    type: detected.type || 'pilihan_ganda',
                    explanation: '',
                    score: detected.type === 'pilihan_ganda_kompleks' ? 4 : 2,
                    difficulty: 'sedang',
                    explicitType: Boolean(detected.type)
                };

                section = 'question';
                return;
            }

            if (!current) return;

            const typeMatch = line.match(
                /^Jenis\s*:\s*(PGK|PG|PILIHAN\s+GANDA\s+KOMPLEKS|PILIHAN\s+GANDA)\s*$/i
            );

            if (typeMatch) {
                const type = normalizeType(typeMatch[1]);

                if (type) {
                    current.type = type;
                    current.score =
                        type === 'pilihan_ganda_kompleks' ? 4 : 2;
                    current.explicitType = true;
                }

                return;
            }

            const explanationMatch = line.match(
                /^Pembahasan\s*:\s*(.*)$/i
            );

            if (explanationMatch) {
                current.explanation = explanationMatch[1];
                section = 'explanation';
                return;
            }

            const answerMatch = line.match(
                /^(?:Kunci|Jawaban)\s*:\s*(.*)$/i
            );

            if (answerMatch) {
                current.answers = answerMatch[1]
                    .split(/[,;]/)
                    .map(value => value.trim().toUpperCase())
                    .filter(Boolean);

                section = 'answer';
                return;
            }

            const optionMatch = line.match(/^([A-E])[.)]\s*(.*)$/i);

            if (optionMatch) {
                current.options.push({
                    label: optionMatch[1].toUpperCase(),
                    text: optionMatch[2]
                });

                section = 'options';
                return;
            }

            if (section === 'question') {
                current.question_text +=
                    (current.question_text ? '\n' : '') + line;
                return;
            }

            if (section === 'options' && current.options.length > 0) {
                current.options[current.options.length - 1].text +=
                    '\n' + line;
                return;
            }

            if (section === 'explanation') {
                current.explanation += '\n' + line;
            }
        });

        finishCurrent();

        questions.forEach(function (question) {
            if (!question.explicitType) {
                question.type = question.answers.length > 1
                    ? 'pilihan_ganda_kompleks'
                    : 'pilihan_ganda';
            }

            question.score =
                question.type === 'pilihan_ganda_kompleks' ? 4 : 2;

            delete question.explicitType;
        });

        return questions;
    }

    /*
     * RENDER PRATINJAU MEDIA
     */
    function renderMediaPreview(input) {
        const file = input.files[0];

        const container = input.closest('.qb-media')
            .querySelector('.qb-file-preview');

        container.innerHTML = '';
        container.classList.remove('active');

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'video/mp4',
            'video/webm',
            'video/ogg'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung.');
            input.value = '';
            return;
        }

        if (file.size > 50 * 1024 * 1024) {
            alert('Ukuran file maksimal 50 MB.');
            input.value = '';
            return;
        }

        const url = URL.createObjectURL(file);

        if (file.type.startsWith('image/')) {
            const image = document.createElement('img');
            image.src = url;
            image.alt = 'Pratinjau gambar soal';
            container.appendChild(image);
        } else {
            const video = document.createElement('video');
            video.src = url;
            video.controls = true;
            container.appendChild(video);
        }

        const filename = document.createElement('div');
        filename.className = 'qb-file-name';
        filename.textContent = file.name;

        container.appendChild(filename);
        container.classList.add('active');
    }

    /*
     * RENDER PRATINJAU SOAL DAN MATHJAX
     */
    function renderPreview() {
        if (
            window.MathJax &&
            typeof window.MathJax.typesetClear === 'function'
        ) {
            window.MathJax.typesetClear([preview]);
        }

        preview.innerHTML = '';

        parsedQuestions.forEach(function (question, index) {
            const card = document.createElement('div');
            card.className = 'qb-question';

            const isComplex =
                question.type === 'pilihan_ganda_kompleks';

            const optionsHtml = question.options.map(function (option) {
                const correct = question.answers.includes(option.label);

                return `
                    <div class="qb-option ${correct ? 'correct' : ''}">
                        <span class="qb-option-label">${escapeHtml(option.label)}.</span>
                        <span class="qb-math-content">${escapeHtml(option.text)}</span>
                        ${correct ? '<strong>✓</strong>' : ''}
                    </div>
                `;
            }).join('');

            card.innerHTML = `
                <div class="qb-question-top">
                    <span class="qb-question-number">SOAL ${question.number}</span>
                    <span class="qb-question-count">${question.options.length} pilihan jawaban</span>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">
                    <span style="padding:5px 9px;border-radius:6px;background:${isComplex ? '#fff4e5' : '#edf3ff'};color:${isComplex ? '#a45b13' : '#315fbd'};font-size:10px;font-weight:800">
                        ${isComplex ? 'PILIHAN GANDA KOMPLEKS' : 'PILIHAN GANDA BIASA'}
                    </span>
                    <span style="padding:5px 9px;border-radius:6px;background:#f1f5f9;color:#526075;font-size:10px;font-weight:700">
                        ${question.score} POIN
                    </span>
                </div>

                <div class="qb-question-text qb-math-content">${escapeHtml(question.question_text)}</div>

                <div>${optionsHtml}</div>

                <div class="qb-answer">
                    ✓ Kunci jawaban: ${escapeHtml(question.answers.join(', '))}
                </div>

                ${question.explanation ? `
                    <div class="qb-explanation qb-math-content">
                        Pembahasan: ${escapeHtml(question.explanation)}
                    </div>
                ` : ''}

                <div class="qb-media">
                    <div class="qb-media-header">
                        <strong>Gambar atau video soal ${index + 1}</strong>
                        <small>Opsional. Maksimal 50 MB.</small>
                    </div>

                    <div class="qb-upload-area">
                        <div class="qb-upload-icon">▧</div>
                        <div class="qb-upload-text">
                            <strong>Pilih gambar atau video</strong>
                            <small>JPG, JPEG, PNG, WebP, MP4, WebM, OGG.</small>
                        </div>
                        <input
                            type="file"
                            class="qb-file-input"
                            name="question_media[${index}]"
                            accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/ogg"
                        >
                    </div>

                    <div class="qb-file-preview"></div>
                </div>
            `;

            preview.appendChild(card);
        });

        preview.querySelectorAll('.qb-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                renderMediaPreview(this);
            });
        });

        document.getElementById('totalQuestions').textContent =
            parsedQuestions.length;

        previewSection.hidden = false;
        hiddenInput.value = JSON.stringify(parsedQuestions);
        saveButton.disabled = parsedQuestions.length === 0;

        if (
            window.MathJax &&
            typeof window.MathJax.typesetPromise === 'function'
        ) {
            window.MathJax.typesetPromise([preview]).catch(function (error) {
                console.error('MathJax gagal merender rumus:', error);
            });
        }
    }

    /*
     * TOMBOL PROSES SOAL
     */
    parseButton.addEventListener('click', function () {
        errorsBox.hidden = true;
        errorsBox.innerHTML = '';

        parsedQuestions = [];
        hiddenInput.value = '';
        saveButton.disabled = true;

        const source = textarea.value.trim();

        if (!source) {
            status.textContent = 'Masukkan soal terlebih dahulu.';
            previewSection.hidden = true;
            return;
        }

        const blocks = parseBulkQuestions(source);
        const errors = [];

        if (blocks.length === 0) {
            errors.push('Tidak ditemukan soal bernomor.');
        }

        blocks.forEach(function (question, index) {
            const number = question.number || (index + 1);

            if (!question.question_text.trim()) {
                errors.push(`Soal ${number}: pertanyaan belum diisi.`);
            }

            if (question.options.length < 2) {
                errors.push(`Soal ${number}: minimal harus memiliki dua pilihan.`);
            }

            if (question.options.length > 5) {
                errors.push(
                    `Soal ${number}: maksimal lima pilihan. Terbaca ${question.options.length} pilihan: ` +
                    question.options.map(option =>
                        `${option.label}=${option.text.replace(/\s+/g, ' ').trim()}`
                    ).join(' | ')
                );
            }

            const labels = question.options.map(function (option) {
                return String(option.label).trim().toUpperCase();
            });

            const duplicateLabels = [...new Set(
                labels.filter(function (label, labelIndex) {
                    return labels.indexOf(label) !== labelIndex;
                })
            )];

            if (duplicateLabels.length > 0) {
                errors.push(
                    `Soal ${number}: label pilihan ${duplicateLabels.join(', ')} terdeteksi duplikat.`
                );
            }

            const expectedLabels = ['A', 'B', 'C', 'D', 'E'];

            if (labels.some(label => !expectedLabels.includes(label))) {
                errors.push(`Soal ${number}: label pilihan harus menggunakan A sampai E.`);
            }

            question.options.forEach(function (option) {
                if (!option.text.trim()) {
                    errors.push(`Soal ${number}: pilihan ${option.label} belum diisi.`);
                }
            });

            if (!question.answers || question.answers.length === 0) {
                errors.push(`Soal ${number}: kunci jawaban belum ditulis.`);
            } else {
                question.answers.forEach(function (answer) {
                    if (!labels.includes(answer)) {
                        errors.push(
                            `Soal ${number}: kunci jawaban ${answer} tidak cocok dengan pilihan.`
                        );
                    }
                });

                if (new Set(question.answers).size !== question.answers.length) {
                    errors.push(`Soal ${number}: terdapat kunci jawaban duplikat.`);
                }

                if (
                    question.type === 'pilihan_ganda' &&
                    question.answers.length !== 1
                ) {
                    errors.push(
                        `Soal ${number}: pilihan ganda biasa harus memiliki tepat satu jawaban benar.`
                    );
                }

                if (
                    question.type === 'pilihan_ganda_kompleks' &&
                    question.answers.length < 2
                ) {
                    errors.push(
                        `Soal ${number}: pilihan ganda kompleks minimal memiliki dua jawaban benar.`
                    );
                }
            }
        });

        if (errors.length > 0) {
            errorsBox.hidden = false;

            errorsBox.innerHTML =
                '<strong>Periksa kembali format soal:</strong><ul>' +
                errors.map(error => `<li>${escapeHtml(error)}</li>`).join('') +
                '</ul>';

            status.textContent = 'Ada kesalahan dalam format soal.';
            previewSection.hidden = true;
            saveButton.disabled = true;

            return;
        }

        parsedQuestions = blocks;
        renderPreview();

        status.textContent =
            `${blocks.length} soal berhasil diproses dan siap diperiksa.`;
    });

    /*
     * PRATINJAU TAMPILAN SISWA
     */
    const studentModal = document.getElementById('studentPreviewModal');
    const openStudentPreviewButton = document.getElementById('openStudentPreview');
    const closeStudentPreviewButton = document.getElementById('closeStudentPreview');
    const finishStudentPreviewButton = document.getElementById('finishStudentPreview');

    const studentQuestionText = document.getElementById('studentQuestionText');
    const studentQuestionMedia = document.getElementById('studentQuestionMedia');
    const studentQuestionOptions = document.getElementById('studentQuestionOptions');
    const studentQuestionNavigation = document.getElementById('studentQuestionNavigation');

    const studentPreviousButton = document.getElementById('studentPreviousQuestion');
    const studentNextButton = document.getElementById('studentNextQuestion');

    let studentCurrentIndex = 0;
    let studentAnswers = {};

    function getStudentAnsweredCount() {
        return Object.values(studentAnswers).filter(function (answer) {
            return Array.isArray(answer) && answer.length > 0;
        }).length;
    }

    function openStudentPreview() {
        if (!parsedQuestions.length) {
            alert('Proses soal terlebih dahulu sebelum membuka pratinjau siswa.');
            return;
        }

        studentCurrentIndex = 0;
        studentAnswers = {};

        const subjectSelect = form.querySelector('[name="subject_id"]');
        const subjectText = subjectSelect.options[subjectSelect.selectedIndex]?.text || 'Belum dipilih';
        const bankName = form.querySelector('[name="name"]').value.trim();

        document.getElementById('studentPreviewSubject').textContent = subjectText;
        document.getElementById('studentPreviewBankName').textContent =
            bankName || 'Pratinjau Bank Soal';

        studentModal.hidden = false;
        document.body.classList.add('qb-modal-open');

        renderStudentNavigation();
        renderStudentQuestion();
    }

    function closeStudentPreview() {
        studentModal.hidden = true;
        document.body.classList.remove('qb-modal-open');
    }

    function renderStudentNavigation() {
        studentQuestionNavigation.innerHTML = '';

        parsedQuestions.forEach(function (question, index) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'qb-student-nav-item';

            const answers = studentAnswers[index] || [];
            const answered = answers.length > 0;

            if (index === studentCurrentIndex) {
                button.classList.add('current');
            } else if (answered) {
                button.classList.add('answered');
            }

            button.textContent = index + 1;
            button.setAttribute('aria-label', 'Buka soal ' + (index + 1));

            button.addEventListener('click', function () {
                studentCurrentIndex = index;
                renderStudentNavigation();
                renderStudentQuestion();
            });

            studentQuestionNavigation.appendChild(button);
        });

        const answeredCount = getStudentAnsweredCount();
        const total = parsedQuestions.length;

        document.getElementById('studentNavigationTotal').textContent =
            total + ' soal';

        document.getElementById('studentAnsweredLabel').textContent =
            answeredCount + ' dijawab';

        document.getElementById('studentFooterAnswered').textContent =
            answeredCount + ' dari ' + total + ' soal dijawab';

        document.getElementById('studentProgressBar').style.width =
            (total ? (answeredCount / total) * 100 : 0) + '%';
    }

    function renderStudentQuestion() {
        const question = parsedQuestions[studentCurrentIndex];

        if (!question) return;

        const isComplex =
            question.type === 'pilihan_ganda_kompleks';

        document.getElementById('studentProgressLabel').textContent =
            'Soal ' + (studentCurrentIndex + 1) + ' dari ' + parsedQuestions.length;

        document.getElementById('studentQuestionNumber').textContent =
            'SOAL ' + (studentCurrentIndex + 1);

        document.getElementById('studentQuestionType').textContent =
            isComplex ? 'PILIHAN GANDA KOMPLEKS' : 'PILIHAN GANDA';

        document.getElementById('studentAnswerInstruction').textContent =
            isComplex
                ? 'Pilih semua jawaban yang menurutmu benar.'
                : 'Pilih satu jawaban yang paling tepat.';

        studentQuestionText.innerHTML = escapeHtml(question.question_text);

        studentQuestionOptions.innerHTML = '';

        const selectedAnswers = studentAnswers[studentCurrentIndex] || [];

        question.options.forEach(function (option, optionIndex) {
            const label = document.createElement('label');
            label.className = 'qb-student-option';

            const input = document.createElement('input');
            input.type = isComplex ? 'checkbox' : 'radio';
            input.name = 'student_answer_' + studentCurrentIndex;
            input.value = option.label;
            input.checked = selectedAnswers.includes(option.label);

            const optionLabel = document.createElement('span');
            optionLabel.className = 'qb-student-option-label';
            optionLabel.textContent = option.label;

            const optionText = document.createElement('span');
            optionText.className = 'qb-student-option-text qb-math-content';
            optionText.innerHTML = escapeHtml(option.text);

            if (input.checked) {
                label.classList.add('selected');
            }

            input.addEventListener('change', function () {
                if (isComplex) {
                    let answers = studentAnswers[studentCurrentIndex] || [];

                    if (this.checked) {
                        if (!answers.includes(option.label)) {
                            answers.push(option.label);
                        }
                    } else {
                        answers = answers.filter(function (answer) {
                            return answer !== option.label;
                        });
                    }

                    studentAnswers[studentCurrentIndex] = answers;
                } else {
                    studentAnswers[studentCurrentIndex] = [option.label];
                }

                renderStudentQuestion();
                renderStudentNavigation();
            });

            label.appendChild(input);
            label.appendChild(optionLabel);
            label.appendChild(optionText);

            studentQuestionOptions.appendChild(label);
        });

        /*
         * TAMPILKAN MEDIA YANG DIPILIH GURU
         */
        studentQuestionMedia.innerHTML = '';
        studentQuestionMedia.hidden = true;

        const mediaInput = preview.querySelector(
            `.qb-file-input[name="question_media[${studentCurrentIndex}]"]`
        );

        if (mediaInput && mediaInput.files && mediaInput.files[0]) {
            const file = mediaInput.files[0];
            const objectUrl = URL.createObjectURL(file);

            if (file.type.startsWith('image/')) {
                const image = document.createElement('img');
                image.src = objectUrl;
                image.alt = 'Media pertanyaan';
                studentQuestionMedia.appendChild(image);
            } else if (file.type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = objectUrl;
                video.controls = true;
                studentQuestionMedia.appendChild(video);
            }

            studentQuestionMedia.hidden = false;
        }

        studentPreviousButton.disabled = studentCurrentIndex === 0;
        studentNextButton.disabled =
            studentCurrentIndex === parsedQuestions.length - 1;

        if (
            window.MathJax &&
            typeof window.MathJax.typesetPromise === 'function'
        ) {
            window.MathJax.typesetPromise([
                studentQuestionText,
                studentQuestionOptions
            ]).catch(function (error) {
                console.error('Gagal merender rumus pratinjau siswa:', error);
            });
        }
    }

    openStudentPreviewButton.addEventListener('click', openStudentPreview);

    closeStudentPreviewButton.addEventListener('click', closeStudentPreview);
    finishStudentPreviewButton.addEventListener('click', closeStudentPreview);

    studentModal.addEventListener('click', function (event) {
        if (event.target === studentModal) {
            closeStudentPreview();
        }
    });

    studentPreviousButton.addEventListener('click', function () {
        if (studentCurrentIndex > 0) {
            studentCurrentIndex--;
            renderStudentNavigation();
            renderStudentQuestion();
        }
    });

    studentNextButton.addEventListener('click', function () {
        if (studentCurrentIndex < parsedQuestions.length - 1) {
            studentCurrentIndex++;
            renderStudentNavigation();
            renderStudentQuestion();
        }
    });

    /*
     * VALIDASI SEBELUM MENYIMPAN
     */
    form.addEventListener('submit', function (event) {
        if (parsedQuestions.length === 0 || !hiddenInput.value) {
            event.preventDefault();

            alert('Proses soal terlebih dahulu sebelum menyimpan bank soal.');
            return;
        }

        if (!confirm(`Simpan bank soal dengan ${parsedQuestions.length} soal?`)) {
            event.preventDefault();
        }
    });
});
</script>
@endpush
