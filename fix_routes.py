import os

def replace_in_file(filepath, old_str, new_str):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    if old_str in content:
        content = content.replace(old_str, new_str)
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f"Updated: {filepath}")

for root, dirs, files in os.walk(r'C:\laragon\www\LARAVEL-PERRPUS\resources\views'):
    for file in files:
        if file.endswith('.blade.php'):
            filepath = os.path.join(root, file)
            replace_in_file(filepath, "route('login.form')", "route('login')")
