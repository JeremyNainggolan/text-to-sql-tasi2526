import matplotlib.pyplot as plt
import pandas as pd

data = {
    'Model': ['Qwen3-wo-Think', 'Qwen3-Think', 'A1', 'A2-wo-Think', 'A2-Think', 'B1', 'B2-wo-Think', 'B2-Think', 'C-wo-Think', 'C-Think'],
    'Latensi (s)': [5.26, 56.46, 0, 3.24, 59.27, 0, 5.90, 114.13, 20.19, 84.42],
    'Akurasi (%)': [53.06, 53.46, 45.44, 46.54, 51.11, 60.89, 57.50, 60.04, 52.74, 63.63]
}
df = pd.DataFrame(data)

plt.figure(figsize=(10, 6))
plt.scatter(df['Latensi (s)'], df['Akurasi (%)'], color='teal', s=100, edgecolors='black')

for i, txt in enumerate(df['Model']):
    plt.annotate(txt, (df['Latensi (s)'][i] + 3, df['Akurasi (%)'][i] + 0.2))

plt.title('Evaluasi Model: Akurasi vs Latensi Inferensi', fontsize=14)
plt.xlabel('Latensi (s) - (Semakin rendah semakin cepat)', fontsize=12)
plt.ylabel('Akurasi (%) - (Semakin tinggi semakin baik)', fontsize=12)
plt.grid(True, linestyle='--', alpha=0.6)

plt.show()