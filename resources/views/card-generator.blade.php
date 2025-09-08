<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <title>Festival Business Card Generator</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <style>
        body { background-color: #f3f4f6; background-image: radial-gradient(#d1d5db 1px, transparent 1px); background-size: 16px 16px; }
        .error-text { color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body class="font-sans antialiased">

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <div x-data="cardGenerator()" x-init="init()">
        
        <header class="text-center mb-8">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-800">Festival Business Card Generator</h1>
            <p class="text-md text-gray-600 mt-2">Create a beautiful card for any occasion!</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-2xl font-semibold mb-4 text-gray-700 border-b pb-2">Customize Your Card</h2>
                <form @submit.prevent="generateCard" id="cardForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Doctor's Name</label>
                        <input type="text" id="name" name="name" x-model="formData.name" placeholder="e.g., Dr. Jane Doe" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <div x-show="errors.name" x-text="errors.name" class="error-text"></div>
                    </div>
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">Title / Designation</label>
                        <input type="text" id="title" name="title" x-model="formData.title" placeholder="e.g., Physician & Consultant" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <div x-show="errors.title" x-text="errors.title" class="error-text"></div>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input type="text" id="phone" name="phone" x-model="formData.phone" placeholder="e.g., 415-999-9999" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <div x-show="errors.phone" x-text="errors.phone" class="error-text"></div>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" id="email" name="email" x-model="formData.email" placeholder="e.g., john@email.com" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <div x-show="errors.email" x-text="errors.email" class="error-text"></div>
                    </div>
                    <div>
                        <label for="festivalKey" class="block text-sm font-medium text-gray-700">Select Template</label>
                        <select id="festivalKey" name="festivalKey" x-model="formData.festivalKey" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">-- Choose a template --</option>
                            @foreach ($templates as $key => $template)
                                <option value="{{ $key }}">{{ $template['name'] }}</option>
                            @endforeach
                        </select>
                        <div x-show="errors.festivalKey" x-text="errors.festivalKey" class="error-text"></div>
                    </div>
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700">Upload Photo (Max 200x200px, 5MB)</label>
                        <input type="file" id="image" name="image" @change="handleImageUpload" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                        <div x-show="errors.image" x-text="errors.image" class="error-text"></div>
                    </div>
                    <div class="pt-4">
                         <button type="submit" :disabled="isLoading" class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-300 disabled:bg-indigo-300">
                            <span x-show="!isLoading">Generate Preview</span>
                            <span x-show="isLoading">Validating...</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-semibold mb-4 text-gray-700 border-b pb-2">Card Preview</h2>

    <div x-show="!card.generated" class="flex items-center justify-center h-80 bg-gray-100 rounded-lg text-gray-500">
        <p>Your card preview will appear here...</p>
    </div>

    <div x-show="card.generated" x-cloak>
        <div id="businessCard" 
            class="mx-auto w-full max-w-md p-2 rounded-lg aspect-[1.77] flex" 
            :class="card.style.background_color">

            <div class="w-full h-full border-2 border-dotted rounded-md p-4 sm:p-6 flex items-center" :class="card.style.border_color">
                <div class="flex w-full items-center">
                    <div class="w-2/3 flex flex-col justify-center pr-3">
                        <h2 class="text-3xl sm:text-4xl font-extrabold uppercase tracking-wide" :class="card.style.primary_text_color" x-text="card.name"></h2>
                        <p class="text-lg" :class="card.style.secondary_text_color" x-text="card.title"></p>

                        <div class="mt-6 space-y-3 text-sm" :class="card.style.secondary_text_color">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                                <span x-text="card.phone"></span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                                <span x-text="card.email"></span>
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 flex flex-col items-center justify-center text-center">
                        <div class="w-24 h-24 rounded-full overflow-hidden border-2" :class="card.style.border_color">
                            <img :src="card.image" alt="User Photo" class="w-full h-full object-cover">
                        </div>
                        <h3 class="mt-2 text-md font-bold uppercase" :class="card.style.primary_text_color" x-text="card.greeting"></h3>
                        <p class="text-xs tracking-widest" :class="card.style.secondary_text_color" x-text="card.style.slogan_text"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 text-center">
            <button @click="downloadCard" class="w-full sm:w-auto bg-green-600 text-white font-bold py-2 px-6 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-300">
                Download as PNG
            </button>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<script>
    function cardGenerator() {
        return {
            templates: @json($templates),
            isLoading: false,
            errors: {},

            // Default form data
            formData: {
                name: '',
                title: '',
                phone: '',
                email: '',
                festivalKey: '',
                image: null,
            },

            // Default card structure (prevents undefined errors)
            card: {
                generated: false,
                name: '',
                title: '',
                phone: '',
                email: '',
                greeting: '',
                image: '',
                style: {
                    background_color: '',
                    border_color: '',
                    primary_text_color: '',
                    secondary_text_color: '',
                    slogan_text: '',
                }
            },

            init() {
                // Optional init logic if needed
            },

            // Client-side image validation
            handleImageUpload(event) {
                this.errors.image = null;
                const file = event.target.files[0];
                if (!file) return;

                if (file.size > 5 * 1024 * 1024) {
                    this.errors.image = 'The image must not be greater than 5MB.';
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        if (img.width > 200 || img.height > 200) {
                            this.errors.image = 'The image dimensions must be 200x200 pixels or smaller.';
                        }
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            },

            // Generate card with backend validation
            async generateCard() {
                this.isLoading = true;
                this.errors = {};
                this.card.generated = false;

                const form = document.getElementById('cardForm');
                const formData = new FormData(form);

                try {
                    const response = await fetch("{{ route('card.generate') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        if (response.status === 422) {
                            this.errors = result.errors;
                        }
                        throw new Error(result.message || 'Validation failed');
                    }

                    const validatedData = result.data;
                    const selectedTemplate = this.templates[validatedData.festivalKey];

                    if (!selectedTemplate) {
                        alert('Could not find the selected template. Please choose a valid option from the dropdown.');
                        throw new Error('Invalid template selected.');
                    }

                    this.card = {
                        generated: true,
                        name: validatedData.name,
                        title: validatedData.title,
                        phone: validatedData.phone,
                        email: validatedData.email,
                        greeting: selectedTemplate.greeting_text,
                        image: validatedData.imageUrl,
                        style: selectedTemplate,
                    };

                } catch (error) {
                    console.error('An error occurred:', error);
                } finally {
                    this.isLoading = false;
                }
            },

            // Download card as PNG
            downloadCard() {
                const cardElement = document.getElementById('businessCard');
                if (!cardElement) {
                    alert('No card to download!');
                    return;
                }

                html2canvas(cardElement).then(canvas => {
                    const link = document.createElement('a');
                    link.href = canvas.toDataURL('image/png');
                    link.download = 'business_card.png';
                    link.click();
                });
            }
        }
    }
</script>

</body>
</html>