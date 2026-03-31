import os

def replace_in_file(filepath, old_str, new_str):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    if old_str in content:
        content = content.replace(old_str, new_str)
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f"Updated: {filepath}")

# Update views
for root, dirs, files in os.walk(r'C:\laragon\www\LARAVEL-PERRPUS\resources\views'):
    for file in files:
        if file.endswith('.blade.php'):
            filepath = os.path.join(root, file)
            replace_in_file(filepath, 'Library Portal', 'BOR-D-BOOK')

# Update .env
env_path = r'C:\laragon\www\LARAVEL-PERRPUS\.env'
replace_in_file(env_path, 'APP_NAME=Laravel', 'APP_NAME=BOR-D-BOOK')
