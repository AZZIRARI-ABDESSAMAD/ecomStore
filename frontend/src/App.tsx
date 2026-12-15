import { useState } from 'react'
import type { ChangeEvent, FormEvent } from 'react'
import {
  Check,
  ChevronLeft,
  Coffee,
  Flame,
  Gift,
  Loader2,
  MessageCircle,
  Minus,
  Plus,
  ShieldCheck,
  Truck,
} from 'lucide-react'
import './App.css'

declare global {
  interface Window {
    fbq?: (...args: unknown[]) => void
  }
}

type OrderForm = {
  name: string
  phone: string
  cityAddress: string
}

const productColors = [
  { name: 'Silver', label: 'فضي', value: '#c1c0b9', available: true },
  { name: 'Navy Blue', label: 'أزرق غامق', value: '#113850', available: true },
  { name: 'Pink', label: 'وردي', value: '#e8b3ab', available: true },
  { name: 'Mint Green', label: 'أخضر فاتح', value: '#83c8ad', available: true },
  { name: 'Gray', label: 'رمادي', value: '#68747b', available: true },
  { name: 'Black', label: 'كحل', value: '#242424', available: true },
] as const

type ProductColor = (typeof productColors)[number]['name']

const initialForm: OrderForm = {
  name: '',
  phone: '',
  cityAddress: '',
}

const initialQuantities: Record<ProductColor, number> = {
  Silver: 0,
  'Navy Blue': 0,
  Pink: 0,
  'Mint Green': 0,
  Gray: 0,
  Black: 0,
}

const getTotalPrice = (quantity: number) => {
  if (quantity <= 1) return quantity * 119
  return 230 + (quantity - 2) * 120
}

function App() {
  const [form, setForm] = useState<OrderForm>(initialForm)
  const [submitted, setSubmitted] = useState(false)
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [quantities, setQuantities] = useState<Record<ProductColor, number>>(initialQuantities)
  const totalQuantity = Object.values(quantities).reduce((sum, value) => sum + value, 0)
  const totalPrice = getTotalPrice(totalQuantity)
  const selectedColors = productColors
    .filter((color) => quantities[color.name] > 0)
    .map((color) => `${color.label} × ${quantities[color.name]}`)
  const whatsappOrderUrl = `https://wa.me/212663135989?text=${encodeURIComponent(
    selectedColors.length > 0
      ? `السلام عليكم، بغيت نطلب طقم تيرموس + 3 كيسان (${selectedColors.join('، ')} - ${totalPrice} درهم)`
      : 'السلام عليكم، بغيت نطلب طقم تيرموس + 3 كيسان',
  )}`

  const updateQuantity = (color: ProductColor, delta: number) => {
    setQuantities((current) => ({
      ...current,
      [color]: Math.max(0, Math.min(10, current[color] + delta)),
    }))
  }

  const scrollToOrder = () => {
    document.querySelector('#order-form')?.scrollIntoView({ behavior: 'smooth' })
  }

  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault()
    if (isSubmitting) return

    setIsSubmitting(true)
    const apiBaseUrl = (import.meta.env.VITE_API_URL || '').replace(/\/+$/, '')
    fetch(`${apiBaseUrl}/api/orders`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        name: form.name,
        phone: form.phone,
        city_address: form.cityAddress,
        quantities,
      }),
    })
      .then(async (response) => {
        if (!response.ok) {
          const body = await response.json().catch(() => null)
          throw new Error(body?.message || 'تعذر إرسال الطلب')
        }
        window.fbq?.('track', 'Purchase', {
          value: totalPrice,
          currency: 'MAD',
          num_items: totalQuantity,
        })
        setSubmitted(true)
      })
      .catch((error: Error) => {
        window.alert(error.message)
      })
      .finally(() => {
        setIsSubmitting(false)
      })
  }

  const handleChange = (
    event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>,
  ) => {
    const { name, value } = event.target
    setForm((current) => ({ ...current, [name]: value }))
  }

  return (
    <main dir="rtl" lang="ar-MA">
      <nav className="nav">
        <button className="brand" type="button" onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}>
          THERM<span>MOS</span>
        </button>
        <button className="nav-cta" type="button" onClick={scrollToOrder}>
          طلب دابا
          <ChevronLeft size={18} />
        </button>
        <div className="nav-order-actions">
          <button className="nav-cta" type="button" onClick={scrollToOrder}>
            تسجيل طلب
            <ChevronLeft size={18} />
          </button>
          <a
            className="nav-whatsapp-cta"
            href={whatsappOrderUrl}
            target="_blank"
            rel="noopener noreferrer"
          >
            <MessageCircle size={18} aria-hidden="true" />
            اطلب عبر واتساب
          </a>
        </div>
      </nav>

      <section className="hero">
        <div className="hero-copy">
          <div className="eyebrow">
            <span><Gift size={16} /> العرض الخاص</span>
          </div>
          <h1>
            مشروبك يبقى <em>سخون ولا بارد</em>
            <br />طوال النهار
          </h1>
          <p className="hero-lead">
            ThermMos طقم حديث للعزل الحراري، سهل الحمل ومناسب لكل لحظة.
            خليه معاك للخدمة، فالدار، ولا فالسفر.
          </p>

          <div className="price-row">
            <div>
              <span className="old-price">150 د.م</span>
              <strong>119 د.م</strong>
            </div>
          </div>

          <div className="hero-order-actions">
            <button className="primary-cta" type="button" onClick={scrollToOrder}>
              تسجيل طلب
              <ChevronLeft size={21} />
            </button>
            <a
              className="whatsapp-order-button hero-whatsapp-button"
              href={whatsappOrderUrl}
              target="_blank"
              rel="noopener noreferrer"
            >
              <MessageCircle size={20} aria-hidden="true" />
              اطلب عبر واتساب 📲
            </a>
          </div>

          <div className="trust-row">
            <span><Truck size={18} /> توصيل مجاني لجميع المدن</span>
            <span><ShieldCheck size={18} /> الدفع عند الاستلام</span>
          </div>
        </div>

        <div className="hero-media">
          <div className="hero-ring">
            <img
              src="/images/hero.webp"
              alt="طقم قارورة وفناجين حرارية"
              loading="eager"
              fetchPriority="high"
            />
          </div>
          <div className="floating-card card-hot">
            <Flame size={21} />
            <div><strong>12 س</strong><span>سخون</span></div>
          </div>
          <div className="floating-card card-cold">
            <Coffee size={21} />
            <div><strong>12 س</strong><span>بارد</span></div>
          </div>
        </div>
      </section>

      <section className="features" aria-label="مميزات المنتوج">
        <article>
          <div className="feature-icon"><ShieldCheck /></div>
          <div><strong>ستانليس ستيل</strong><span>جودة متينة وصحية</span></div>
        </article>
        <article>
          <div className="feature-icon"><Flame /></div>
          <div><strong>عزل حراري قوي</strong><span>كيحافظ على الحرارة</span></div>
        </article>
        <article>
          <div className="feature-icon"><Coffee /></div>
          <div><strong>طقم كامل</strong><span>قارورة وثلاثة فناجين</span></div>
        </article>
      </section>

      <section className="story">
        <div className="story-image">
          <img src="/images/colors.webp" alt="ThermMos vacuum bottles in Silver, Navy Blue, Pink, Mint Green, Gray, and Black" loading="lazy" />
        </div>
        <div className="story-copy">
          <span className="section-kicker">حل عملي لكل يوم</span>
          <h2>حرارة أو برودة، كما تختار</h2>
          <p>
            سواء كانت قهوتك الصباحية، الماء البارد، أو شايك فطريقك،
            ThermMos حافظ على درجة مشروبك لفترة أطول.
          </p>
          <ul>
            <li><Check /> غلق محكم بدون تسريب</li>
            <li><Check /> خفيف وسهل التنظيف والحمل</li>
            <li><Check /> متوفر بستة ألوان مختلفة</li>
          </ul>
        </div>
      </section>

      <section className="order-section" id="order">
        <div className="order-product">
          <img src="/images/detail.webp" alt="تفاصيل طقم ThermMos" loading="lazy" />
          <div>
            <span>عرض محدود</span>
            <strong>طقم ThermMos VACUUM</strong>
            <p>قنينة + فناجين مع صندوق هدية</p>
          </div>
        </div>

        <form className="order-form" id="order-form" onSubmit={handleSubmit}>
          {submitted ? (
            <div className="success-state">
              <div className="success-icon"><Check /></div>
              <h2>توصلنا بطلبك!</h2>
              <p>غادي نتاصلو بيك باش نأكدو الطلبية.</p>
              <button type="button" onClick={() => {
                setSubmitted(false)
                setForm(initialForm)
                setQuantities(initialQuantities)
              }}>
                طلب جديد
              </button>
            </div>
          ) : (
            <>
              <div className="form-heading">
              <span>كمّل معلوماتك</span>
                <h2>دفع عند الاستلام</h2>
              </div>

              <label>
              الاسم
                <input
                  name="name"
                  value={form.name}
                  onChange={handleChange}
                  placeholder="مثال: سارة"
                  required
                />
              </label>

              <label>
                رقم الهاتف
                <input
                  name="phone"
                  value={form.phone}
                  onChange={handleChange}
                  placeholder="06 XX XX XX XX"
                  dir="ltr"
                  inputMode="tel"
                  pattern="(?:0?6)(?: ?[0-9]{2}){4}"
                  maxLength={14}
                  title="دخل رقم مغربي بصيغة 06 12 34 56 78 أو 6 12 34 56 78"
                  required
                />
              </label>

              <label>
                المدينة والعنوان
                <input
                  name="cityAddress"
                  value={form.cityAddress}
                  onChange={handleChange}
                  placeholder="مثال: المدينة، الحي، الزنقة..."
                  required
                />
              </label>

              <div className="product-options">
                <fieldset className="color-picker">
                  <legend>اختار الألوان والكمية</legend>
                  <div className="color-options">
                    {productColors.map((color) => {
                      return (
                        <div
                          className={`color-option-row${quantities[color.name] > 0 ? ' active' : ''}`}
                          key={color.name}
                        >
                          <div className="color-name">
                            <span className="color-dot" style={{ backgroundColor: color.value }} />
                            <strong>{color.label}</strong>
                          </div>
                          <div className="quantity-control">
                            <button
                              type="button"
                              onClick={() => updateQuantity(color.name, -1)}
                              aria-label={`تنقيص كمية اللون ${color.label}`}
                              disabled={quantities[color.name] === 0}
                            >
                              <Minus size={15} />
                            </button>
                            <strong>{quantities[color.name]}</strong>
                            <button
                              type="button"
                              onClick={() => updateQuantity(color.name, 1)}
                              aria-label={`زيادة كمية اللون ${color.label}`}
                              disabled={quantities[color.name] === 10}
                            >
                              <Plus size={15} />
                            </button>
                          </div>
                        </div>
                      )
                    })}
                  </div>
                </fieldset>
              </div>

              <button
                className={`submit-button${isSubmitting ? ' loading' : ''}`}
                type="submit"
                disabled={totalQuantity === 0 || isSubmitting}
              >
                {isSubmitting ? (
                  <>
                    جاري إرسال طلبك...
                    <Loader2 size={20} className="spin-icon" />
                  </>
                ) : (
                  <>
                    أكد طلبي - {totalPrice} د.م
                    <ChevronLeft size={20} />
                  </>
                )}
              </button>
              <a
                className="whatsapp-order-button"
                href={whatsappOrderUrl}
                target="_blank"
                rel="noopener noreferrer"
              >
                <MessageCircle size={20} aria-hidden="true" />
                اطلب مباشرة عبر واتساب 📲
              </a>
            </>
          )}
        </form>
      </section>

      <footer>
        <button className="brand" type="button" onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}>
          THERM<span>MOS</span>
        </button>
        <p>جودة كترافقك فكل لحظة</p>
      </footer>
    </main>
  )
}

export default App
