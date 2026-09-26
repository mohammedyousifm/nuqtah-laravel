طلب جديد من نموذج التواصل

الاسم: {{ $contact->name }}
الجوال: {{ $contact->phone }}
البريد: {{ $contact->email ?: '—' }}
الخدمة: {{ $contact->service }}
اللغة: {{ $contact->locale }}

{{ $contact->message }}

---
عرض الرسالة في لوحة التحكم: {{ route('admin.messages') }}
