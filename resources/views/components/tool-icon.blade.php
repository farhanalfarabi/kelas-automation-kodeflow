@props(['name'])

@switch($name)
    @case('n8n')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#FFF0F4"/>
            <path d="M8.5 14H12.2M15.8 14H17.5C18.6 14 19 13.3 19.3 12.2L19.8 10.6C20 9.9 20.5 9.5 21.2 9.5H21.8M15.8 14H17.5C18.6 14 19 14.7 19.3 15.8L19.8 17.4C20 18.1 20.5 18.5 21.2 18.5H21.8" stroke="#EA4B71" stroke-width="2" stroke-linecap="round"/>
            <circle cx="6.5" cy="14" r="2.2" fill="#FFFFFF" stroke="#EA4B71" stroke-width="2"/>
            <circle cx="14" cy="14" r="2.2" fill="#FFFFFF" stroke="#EA4B71" stroke-width="2"/>
            <circle cx="22.5" cy="9.5" r="2.1" fill="#FFFFFF" stroke="#EA4B71" stroke-width="2"/>
            <circle cx="22.5" cy="18.5" r="2.1" fill="#FFFFFF" stroke="#EA4B71" stroke-width="2"/>
        </svg>
        @break

    @case('supabase')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#ECFDF5"/>
            <path d="M15.1 22.8C14.6 23.4 13.6 23.1 13.6 22.3V15.4H7.9C7.1 15.4 6.6 14.5 7.1 13.9L13.3 5.2C13.8 4.6 14.8 4.9 14.8 5.7V12.6H20.1C20.9 12.6 21.4 13.5 20.9 14.1L15.1 22.8Z" fill="#3ECF8E"/>
            <path d="M15.1 22.8C14.6 23.4 13.6 23.1 13.6 22.3V15.4H20.1C20.9 15.4 21.3 14.5 20.9 14.1L15.1 22.8Z" fill="#249361"/>
        </svg>
        @break

    @case('openai')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#F3F4F6"/>
            <circle cx="14" cy="14" r="3" stroke="#111827" stroke-width="1.7"/>
            <path d="M14 5.8C16.2 5.8 18 7.6 18 9.8V12.2M14 22.2C11.8 22.2 10 20.4 10 18.2V15.8M6.9 9.9C8 8 10.4 7.3 12.3 8.4L14.4 9.6M21.1 18.1C20 20 17.6 20.7 15.7 19.6L13.6 18.4M6.9 18.1C5.8 16.2 6.5 13.8 8.4 12.7L10.5 11.5M21.1 9.9C22.2 11.8 21.5 14.2 19.6 15.3L17.5 16.5" stroke="#111827" stroke-width="1.65" stroke-linecap="round"/>
        </svg>
        @break

    @case('whatsapp')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#DCFCE7"/>
            <path d="M14 6C9.6 6 6 9.5 6 13.8C6 15.3 6.4 16.7 7.2 17.9L6.1 22L10.3 20.9C11.4 21.5 12.7 21.8 14 21.8C18.4 21.8 22 18.2 22 13.8C22 9.5 18.4 6 14 6Z" fill="#25D366"/>
            <path d="M11.6 10.4C11.4 10 11.2 10 11 10H10.5C10.3 10 10 10.1 9.8 10.4C9.5 10.7 9 11.2 9 12.3C9 13.4 9.8 14.5 9.9 14.6C10 14.8 11.5 17.1 13.9 18C15.8 18.7 16.2 18.6 16.7 18.5C17.2 18.4 18.1 17.9 18.3 17.3C18.5 16.7 18.5 16.2 18.4 16.1C18.3 16 18.1 15.9 17.8 15.8C17.5 15.6 16.4 15.1 16.2 15C16 14.9 15.8 14.9 15.7 15.1C15.5 15.4 15.1 15.9 14.9 16.1C14.8 16.2 14.6 16.3 14.3 16.1C14 16 13.1 15.7 12.1 14.8C11.3 14.1 10.8 13.2 10.6 12.9C10.5 12.7 10.6 12.5 10.8 12.3L11.2 11.8C11.3 11.7 11.4 11.5 11.5 11.3C11.6 11.1 11.5 11 11.5 10.9L11.6 10.4Z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('sheets')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#E6F4EA"/>
            <path d="M9.5 5.8H16L20.2 10V20.5C20.2 21.4 19.5 22.2 18.5 22.2H9.5C8.5 22.2 7.8 21.4 7.8 20.5V7.5C7.8 6.6 8.5 5.8 9.5 5.8Z" fill="#0F9D58"/>
            <path d="M16 5.8V10H20.2L16 5.8Z" fill="#87CEAC"/>
            <rect x="10.2" y="13" width="7.6" height="6" rx="0.8" stroke="#FFFFFF" stroke-width="1.3"/>
            <path d="M10.2 16H17.8M14 13V19" stroke="#FFFFFF" stroke-width="1.2"/>
        </svg>
        @break

    @case('webhook')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#FFEAF6"/>
            <circle cx="14" cy="9.2" r="2.2" fill="#C33B8D"/>
            <circle cx="9.2" cy="18.2" r="2.2" fill="#FF38AD"/>
            <circle cx="18.8" cy="18.2" r="2.2" fill="#C33B8D"/>
            <path d="M12.9 11.1L10.3 16.3M15.1 11.1L17.7 16.3M11.4 18.2H16.6" stroke="#C33B8D" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M10.6 7.5C11.5 6.3 12.7 5.7 14 5.7C16.2 5.7 17.9 7.3 18 9.5" stroke="#FF38AD" stroke-width="1.6" stroke-linecap="round"/>
            <path d="M6.2 16.6C5.6 18.3 6.3 20.4 8 21.3C9.6 22.2 11.5 21.8 12.5 20.5" stroke="#C33B8D" stroke-width="1.6" stroke-linecap="round"/>
            <path d="M19.8 14.5C21.6 14.9 22.7 16.7 22.3 18.6C21.9 20.4 20.2 21.7 18.4 21.6" stroke="#FF38AD" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('telegram')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#E0F2FE"/>
            <circle cx="14" cy="14" r="8" fill="#26A5E4"/>
            <path d="M17.8 10.6L16.3 17.6C16.2 18.1 15.9 18.2 15.4 18L13 16.2L11.8 17.3C11.7 17.4 11.5 17.5 11.3 17.5L11.5 15L16.1 10.9C16.3 10.7 16 10.6 15.7 10.8L10.1 14.3L7.7 13.6C7.2 13.4 7.2 13.1 7.8 12.9L17.1 9.3C17.6 9.1 18 9.4 17.8 10.6Z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('gmail')
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#FEE2E2"/>
            <rect x="6.5" y="9" width="15" height="10.5" rx="2" fill="#FFFFFF" stroke="#EA4335" stroke-width="1.6"/>
            <path d="M7.3 10L14 14.9L20.7 10" stroke="#EA4335" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9.5 19.5V12.5" stroke="#4285F4" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M18.5 19.5V12.5" stroke="#34A853" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        @break

    @case('gmeet')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="2.5" y="5.5" width="13.5" height="13" rx="2.8" fill="#00AC47"/>
            <path d="M16 9.8L20.6 6.6C21.1 6.3 21.8 6.6 21.8 7.2V16.8C21.8 17.4 21.1 17.7 20.6 17.4L16 14.2V9.8Z" fill="#00832D"/>
            <path d="M2.5 8.3C2.5 6.8 3.7 5.5 5.3 5.5H10V11H2.5V8.3Z" fill="#0066DA"/>
            <path d="M10 5.5H13.2C14.7 5.5 16 6.8 16 8.3V11H10V5.5Z" fill="#FFBA00"/>
            <path d="M2.5 11H10V18.5H5.3C3.7 18.5 2.5 17.2 2.5 15.7V11Z" fill="#2684FC"/>
        </svg>
        @break

    @default
        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#FFEAF6"/>
            <circle cx="14" cy="14" r="5" stroke="#FF38AD" stroke-width="2"/>
        </svg>
@endswitch
