import google.generativeai as genai

# ambil model
model = genai.generativeModel("gemini-3-flash-preview")

# menggunakan key API sendiri
genai.configure(api_key="AIzaSyB56_0HGwkKkaAdKpJ0xhnGxo5IPkj-RPE")

#pertanyaan
ask = input("mau tanya apaa gengs?")

#mengolah isi dari pertanyaan
response = model.generate_content(ask)

#output
print(response.text)