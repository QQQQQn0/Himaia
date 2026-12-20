from legacy_content_filters import detect_legacy_content

def detect(text, **enabled):
    return detect_legacy_content(text, enabled)

assert detect("كسم الله", blasphemy=True) == "blasphemy"
assert detect("كحبه", profanity=True) == "profanity"
assert detect("انا شيعي", sectarian=True) == "sectarian"
assert detect("سلام چطوری", persian=True) == "persian"
assert detect("كسم الله", blasphemy=False, profanity=False) is None
assert detect("مرحبا كيف الحال", blasphemy=True, profanity=True, sectarian=True, persian=True) is None
print("LEGACY_CONTENT_FILTERS_OK")
