{{--
    UNIFIED DESIGN TOKEN CONFIG
    Sumber: DESIGN.md "Construct Core" (dipilih sebagai acuan utama sesuai keputusan user)
    4 halaman eks-"ConstruX" (Inter/biru) di-remap ke sini: fontFamily h1/h2/h3/body-md/label-md/table-header
    dipetakan ke Hanken Grotesk & JetBrains Mono, warna primary/secondary/dst memakai palet monokrom.
    JANGAN diubah manual per halaman — semua warna & tipografi wajib berasal dari sini agar konsisten.
--}}
<script>
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          background: "#f8f9fa",
          "on-background": "#191c1d",
          surface: "#f8f9fa",
          "surface-dim": "#d9dadb",
          "surface-bright": "#f8f9fa",
          "surface-container-lowest": "#ffffff",
          "surface-container-low": "#f3f4f5",
          "surface-container": "#edeeef",
          "surface-container-high": "#e7e8e9",
          "surface-container-highest": "#e1e3e4",
          "surface-variant": "#e1e3e4",
          "on-surface": "#191c1d",
          "on-surface-variant": "#4c4546",
          "inverse-surface": "#2e3132",
          "inverse-on-surface": "#f0f1f2",
          outline: "#7e7576",
          "outline-variant": "#cfc4c5",
          "surface-tint": "#5e5e5e",
          primary: "#000000",
          "on-primary": "#ffffff",
          "primary-container": "#1b1b1b",
          "on-primary-container": "#848484",
          "inverse-primary": "#c6c6c6",
          "primary-fixed": "#e2e2e2",
          "primary-fixed-dim": "#c6c6c6",
          "on-primary-fixed": "#1b1b1b",
          "on-primary-fixed-variant": "#474747",
          secondary: "#4648d4",
          "on-secondary": "#ffffff",
          "secondary-container": "#6063ee",
          "on-secondary-container": "#fffbff",
          "secondary-fixed": "#e1e0ff",
          "secondary-fixed-dim": "#c0c1ff",
          "on-secondary-fixed": "#07006c",
          "on-secondary-fixed-variant": "#2f2ebe",
          tertiary: "#000000",
          "on-tertiary": "#ffffff",
          "tertiary-container": "#1b1b1b",
          "on-tertiary-container": "#848484",
          "tertiary-fixed": "#e2e2e2",
          "tertiary-fixed-dim": "#c6c6c6",
          "on-tertiary-fixed": "#1b1b1b",
          "on-tertiary-fixed-variant": "#474747",
          error: "#ba1a1a",
          "on-error": "#ffffff",
          "error-container": "#ffdad6",
          "on-error-container": "#93000a",
          success: "#1e7e34",
          "success-container": "#d7f2de",
          warning: "#b45309",
          "warning-container": "#fef3c7"
        },
        borderRadius: {
          sm: "0.125rem",
          DEFAULT: "0.25rem",
          md: "0.375rem",
          lg: "0.5rem",
          xl: "0.75rem",
          full: "9999px"
        },
        spacing: {
          base: "8px",
          xs: "4px",
          sm: "8px",
          md: "16px",
          lg: "24px",
          xl: "32px",
          "container-margin": "32px",
          gutter: "24px",
          "sidebar-width": "260px"
        },
        fontFamily: {
          // token asli "Construct Core"
          "display-lg": ["Hanken Grotesk", "sans-serif"],
          "headline-md": ["Hanken Grotesk", "sans-serif"],
          "headline-sm": ["Hanken Grotesk", "sans-serif"],
          "body-lg": ["Hanken Grotesk", "sans-serif"],
          "body-sm": ["Hanken Grotesk", "sans-serif"],
          "label-caps": ["JetBrains Mono", "monospace"],
          "stat-number": ["Hanken Grotesk", "sans-serif"],
          // remap token eks-ConstruX (Inter) -> Hanken Grotesk, dipertahankan namanya
          // supaya HTML lama tidak perlu ganti nama class satu-per-satu
          h1: ["Hanken Grotesk", "sans-serif"],
          h2: ["Hanken Grotesk", "sans-serif"],
          h3: ["Hanken Grotesk", "sans-serif"],
          "body-md": ["Hanken Grotesk", "sans-serif"],
          "label-md": ["JetBrains Mono", "monospace"],
          "table-header": ["JetBrains Mono", "monospace"]
        },
        fontSize: {
          "display-lg": ["36px", { lineHeight: "1.2", letterSpacing: "-0.02em", fontWeight: "700" }],
          "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "600" }],
          "headline-sm": ["18px", { lineHeight: "1.4", fontWeight: "600" }],
          "body-lg": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
          "body-sm": ["14px", { lineHeight: "1.5", fontWeight: "400" }],
          "label-caps": ["12px", { lineHeight: "1", letterSpacing: "0.05em", fontWeight: "500" }],
          "stat-number": ["32px", { lineHeight: "1", letterSpacing: "-0.03em", fontWeight: "700" }],
          // remap ukuran token eks-ConstruX supaya proporsinya tetap wajar
          h1: ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }],
          h2: ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "600" }],
          h3: ["20px", { lineHeight: "28px", fontWeight: "600" }],
          "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
          "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "600" }],
          "table-header": ["12px", { lineHeight: "16px", fontWeight: "600" }]
        }
      }
    }
  };
</script>
