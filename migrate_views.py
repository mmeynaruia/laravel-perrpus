import os, re

files = [
    'resources/views/dashboard/admin.blade.php',
    'resources/views/dashboard/petugas.blade.php',
    'resources/views/dashboard/petugas_loans.blade.php',
    'resources/views/books/index.blade.php',
    'resources/views/books/create.blade.php',
    'resources/views/books/edit.blade.php',
    'resources/views/categories/index.blade.php',
    'resources/views/categories/create.blade.php',
    'resources/views/categories/edit.blade.php',
]

for f in files:
    path = os.path.join(r'C:\laragon\www\LARAVEL-PERRPUS', f.replace('/', '\\'))
    if not os.path.exists(path):
        print(f"Skip {path}")
        continue
    with open(path, 'r', encoding='utf-8') as file:
        content = file.read()
    
    header_match = re.search(r'<header[^>]*>(.*?)</header>', content, re.DOTALL | re.IGNORECASE)
    main_match = re.search(r'<main[^>]*>(.*?)</main>', content, re.DOTALL | re.IGNORECASE)
    title_match = re.search(r'<title>(.*?)</title>', content, re.IGNORECASE)
    
    if header_match and main_match:
        header_inner = header_match.group(1).strip()
        main_inner = main_match.group(1).strip()
        title = title_match.group(1).strip() if title_match else 'Library Portal'
        
        new_content = "@extends('layouts.sidebar')\n\n"
        new_content += f"@section('title', '{title}')\n\n"
        new_content += "@section('header')\n"
        new_content += header_inner + "\n"
        new_content += "@endsection\n\n"
        new_content += "@section('content')\n"
        new_content += main_inner + "\n"
        new_content += "@endsection\n"
        
        with open(path, 'w', encoding='utf-8') as file:
            file.write(new_content)
        print(f"Migrated {f}")
    else:
        print(f"Failed to match {f}")
