import React, { useState } from 'react';
import { CheckCircle2, CreditCard, MapPin, PackageCheck, Truck } from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import { PRODUCTS } from '../core/catalog';
import { SeoManager } from '../core/components/SeoManager';
import { computeCartTotals, useArkaStore } from '../core/store';
import type { OrderAddress, OrderRecord, SkinId } from '../core/types';
import { formatToman, navigateWithTransition, PROVINCES_CITIES, toFa } from '../core/utils';

interface CheckoutPageProps {
  skin: SkinId;
}

export const CheckoutPage: React.FC<CheckoutPageProps> = ({ skin }) => {
  const navigate = useNavigate();
  const cart = useArkaStore((s) => s.cart);
  const discountCode = useArkaStore((s) => s.discountCode);
  const savedAddress = useArkaStore((s) => s.account.savedAddress);
  const placeOrder = useArkaStore((s) => s.placeOrder);

  const [step, setStep] = useState<1 | 2 | 3>(1);
  const [address, setAddress] = useState<OrderAddress>(savedAddress);
  const [deliveryOption, setDeliveryOption] = useState<'express' | 'pishtaz'>('express');
  const [timeSlot, setTimeSlot] = useState('ساعت ۱۴ تا ۱۸');
  const [paymentMethod, setPaymentMethod] = useState<'پرداخت آنلاین' | 'پرداخت درب منزل'>('پرداخت آنلاین');
  const [confirmedOrder, setConfirmedOrder] = useState<OrderRecord | null>(null);

  const totals = computeCartTotals(cart, discountCode);
  const deliveryFee = totals.qualifiesFreeShipping ? 0 : deliveryOption === 'express' ? 95_000 : 65_000;
  const provinces = Object.keys(PROVINCES_CITIES);
  const cities = PROVINCES_CITIES[address.province] ?? ['تهران'];

  const panelClass =
    skin === 'glass'
      ? 'bg-white border border-[#0B1218]/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(11,18,24,0.12)]'
      : skin === 'classic'
        ? 'bg-white border border-[#0D0B0C]/[0.08] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-24px_rgba(13,11,12,0.14)]'
        : 'bg-white border border-black/[0.07] rounded-[32px] p-6 sm:p-8 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.12)]';

  if (confirmedOrder) {
    return (
      <div className="max-w-3xl mx-auto px-4 py-12">
        <SeoManager title="سفارش با موفقیت ثبت شد | آرکا بیوتی" description="رسید و کد پیگیری سفارش شما." />
        <div className={`${panelClass} text-center space-y-6`}>
          <div className="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 mx-auto flex items-center justify-center">
            <CheckCircle2 className="w-9 h-9" />
          </div>
          <div className="space-y-1">
            <p className="text-xs opacity-65">تأییدیه سفارش آرکا بیوتی</p>
            <h1 className="text-2xl sm:text-3xl font-bold">سفارش شما با موفقیت ثبت شد!</h1>
            <p className="text-sm opacity-75">
              شماره سفارش: <strong className="tabular-nums">{confirmedOrder.id}</strong> · کد پیگیری مرسوله: <strong>{confirmedOrder.trackingCode}</strong>
            </p>
          </div>

          {/* 4-Step Tracking Timeline */}
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 text-xs">
            {[
              { title: 'ثبت سفارش', active: true },
              { title: 'بسته‌بندی با مهر اصالت', active: true },
              { title: 'تحویل به پیک', active: false },
              { title: 'تحویل به شما', active: false },
            ].map((st, idx) => (
              <div
                key={st.title}
                className={`p-3 rounded-2xl border ${
                  st.active ? 'bg-emerald-50 border-emerald-500 font-bold text-emerald-900' : 'bg-white/60 border-current/15 opacity-60'
                }`}
              >
                <span className="block text-[10px] mb-1 tabular-nums">مرحله {toFa(idx + 1)}</span>
                <span>{st.title}</span>
              </div>
            ))}
          </div>

          <div className="text-right bg-white/75 rounded-2xl p-4 border border-current/15 space-y-2 text-xs">
            <div className="flex justify-between">
              <span>روش ارسال</span>
              <span>{confirmedOrder.deliveryMethod}</span>
            </div>
            <div className="flex justify-between">
              <span>روش پرداخت</span>
              <span>{confirmedOrder.paymentMethod}</span>
            </div>
            <div className="flex justify-between font-bold text-sm pt-2 border-t border-current/10">
              <span>مبلغ کل</span>
              <span className="tabular-nums">{formatToman(confirmedOrder.total)}</span>
            </div>
          </div>

          <div className="flex flex-wrap justify-center gap-3">
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/${skin}/account`))}
              className="h-11 px-6 rounded-2xl bg-[#17120F] text-white text-xs font-bold"
            >
              مشاهده در تاریخچه سفارش‌ها
            </button>
            <button
              type="button"
              onClick={() => navigateWithTransition(() => navigate(`/${skin}`))}
              className="h-11 px-6 rounded-2xl border border-current/25 text-xs font-bold"
            >
              بازگشت به صفحه اصلی
            </button>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="max-w-[1280px] mx-auto px-4 lg:px-8 py-10">
      <SeoManager title="تسویه حساب و ثبت سفارش | آرکا بیوتی" description="ثبت نشانی، انتخاب بازه ارسال و پرداخت آنلاین یا درب منزل." />

      <h1 className="text-3xl font-bold mb-6">تکمیل سفارش و ارسال</h1>

      {cart.length === 0 ? (
        <div className={`${panelClass} text-center py-14 space-y-4`}>
          <p className="text-lg font-bold">سبد خرید شما خالی است</p>
          <button
            type="button"
            onClick={() => navigateWithTransition(() => navigate(`/${skin}/shop`))}
            className="h-11 px-6 rounded-2xl bg-[#17120F] text-white text-xs font-bold"
          >
            رفتن به فروشگاه
          </button>
        </div>
      ) : (
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          {/* Stepper Form */}
          <div className={`lg:col-span-8 space-y-6 ${panelClass}`}>
            {/* Stepper Header */}
            <div className="grid grid-cols-3 gap-2 text-xs font-bold border-b border-current/15 pb-4">
              {[
                { n: 1 as const, label: '۱. نشانی تحویل', icon: MapPin },
                { n: 2 as const, label: '۲. زمان و روش ارسال', icon: Truck },
                { n: 3 as const, label: '۳. پرداخت و تأیید', icon: CreditCard },
              ].map((s) => (
                <button
                  key={s.n}
                  type="button"
                  onClick={() => setStep(s.n)}
                  className={`p-2.5 rounded-xl flex items-center justify-center gap-1.5 border ${
                    step === s.n ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/60 border-current/15'
                  }`}
                >
                  <s.icon className="w-4 h-4 shrink-0" />
                  <span className="truncate">{s.label}</span>
                </button>
              ))}
            </div>

            {step === 1 && (
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                  <label className="block font-bold mb-1">نام و نام خانوادگی</label>
                  <input
                    type="text"
                    value={address.fullName}
                    onChange={(e) => setAddress({ ...address, fullName: e.target.value })}
                    className="w-full h-10 px-3 rounded-xl border border-current/25 bg-white"
                  />
                </div>
                <div>
                  <label className="block font-bold mb-1">شماره موبایل</label>
                  <input
                    type="tel"
                    value={address.phone}
                    onChange={(e) => setAddress({ ...address, phone: e.target.value })}
                    className="w-full h-10 px-3 rounded-xl border border-current/25 bg-white"
                  />
                </div>
                <div>
                  <label className="block font-bold mb-1">استان</label>
                  <select
                    value={address.province}
                    onChange={(e) => {
                      const prov = e.target.value;
                      setAddress({ ...address, province: prov, city: PROVINCES_CITIES[prov][0] });
                    }}
                    className="w-full h-10 px-3 rounded-xl border border-current/25 bg-white"
                  >
                    {provinces.map((p) => (
                      <option key={p} value={p}>{p}</option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block font-bold mb-1">شهر</label>
                  <select
                    value={address.city}
                    onChange={(e) => setAddress({ ...address, city: e.target.value })}
                    className="w-full h-10 px-3 rounded-xl border border-current/25 bg-white"
                  >
                    {cities.map((c) => (
                      <option key={c} value={c}>{c}</option>
                    ))}
                  </select>
                </div>
                <div className="sm:col-span-2">
                  <label className="block font-bold mb-1">نشانی کامل</label>
                  <input
                    type="text"
                    value={address.addressLine}
                    onChange={(e) => setAddress({ ...address, addressLine: e.target.value })}
                    className="w-full h-10 px-3 rounded-xl border border-current/25 bg-white"
                  />
                </div>
                <div>
                  <label className="block font-bold mb-1">کد پستی ۱۰ رقمی</label>
                  <input
                    type="text"
                    value={address.postalCode}
                    onChange={(e) => setAddress({ ...address, postalCode: e.target.value })}
                    className="w-full h-10 px-3 rounded-xl border border-current/25 bg-white"
                  />
                </div>
                <div className="sm:col-span-2 pt-2 flex justify-end">
                  <button
                    type="button"
                    onClick={() => setStep(2)}
                    className="h-11 px-6 rounded-xl bg-[#17120F] text-white font-bold"
                  >
                    ادامه به روش ارسال
                  </button>
                </div>
              </div>
            )}

            {step === 2 && (
              <div className="space-y-5 text-xs">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <button
                    type="button"
                    onClick={() => setDeliveryOption('express')}
                    className={`p-4 rounded-2xl border text-right space-y-1 transition-all ${
                      deliveryOption === 'express' ? 'border-[#17120F] ring-1 ring-[#17120F] bg-white shadow-sm' : 'border-black/10 bg-white/60'
                    }`}
                  >
                    <p className="font-bold text-sm">پیک اکسپرس آرکا (همان روز تهران)</p>
                    <p className="opacity-70">{totals.qualifiesFreeShipping ? 'رایگان' : formatToman(95_000)}</p>
                  </button>
                  <button
                    type="button"
                    onClick={() => setDeliveryOption('pishtaz')}
                    className={`p-4 rounded-2xl border text-right space-y-1 transition-all ${
                      deliveryOption === 'pishtaz' ? 'border-[#17120F] ring-1 ring-[#17120F] bg-white shadow-sm' : 'border-black/10 bg-white/60'
                    }`}
                  >
                    <p className="font-bold text-sm">پست پیشتاز ویژه سراسر کشور</p>
                    <p className="opacity-70">{totals.qualifiesFreeShipping ? 'رایگان' : formatToman(65_000)}</p>
                  </button>
                </div>

                <div>
                  <p className="font-bold mb-2">انتخاب بازه زمانی تحویل:</p>
                  <div className="flex flex-wrap gap-2">
                    {['ساعت ۹ تا ۱۳', 'ساعت ۱۴ تا ۱۸', 'ساعت ۱۸ تا ۲۱'].map((slot) => (
                      <button
                        key={slot}
                        type="button"
                        onClick={() => setTimeSlot(slot)}
                        className={`px-4 py-2 rounded-xl border ${
                          timeSlot === slot ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white/70 border-current/20'
                        }`}
                      >
                        {slot}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="flex justify-end">
                  <button
                    type="button"
                    onClick={() => setStep(3)}
                    className="h-11 px-6 rounded-xl bg-[#17120F] text-white font-bold"
                  >
                    ادامه به پرداخت
                  </button>
                </div>
              </div>
            )}

            {step === 3 && (
              <div className="space-y-5 text-xs">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  {(['پرداخت آنلاین', 'پرداخت درب منزل'] as const).map((pm) => (
                    <button
                      key={pm}
                      type="button"
                      onClick={() => setPaymentMethod(pm)}
                      className={`p-4 rounded-2xl border text-right space-y-1 transition-all ${
                        paymentMethod === pm ? 'border-[#17120F] ring-1 ring-[#17120F] bg-white shadow-sm' : 'border-black/10 bg-white/60'
                      }`}
                    >
                      <p className="font-bold text-sm">{pm}</p>
                      <p className="opacity-70">
                        {pm === 'پرداخت آنلاین' ? 'درگاه امن شتاب بدون کارمزد' : 'کارت‌خوان سیار هنگام تحویل (تهران و کرج)'}
                      </p>
                    </button>
                  ))}
                </div>

                <button
                  type="button"
                  onClick={() => {
                    const order = placeOrder({
                      address,
                      paymentMethod,
                      deliveryMethod: `${deliveryOption === 'express' ? 'پیک اکسپرس' : 'پست پیشتاز'} (${timeSlot})`,
                      deliveryFee,
                    });
                    setConfirmedOrder(order);
                  }}
                  className="w-full h-12 rounded-full bg-[#17120F] hover:bg-[#C82854] transition-colors text-white text-sm font-semibold flex items-center justify-center gap-2"
                >
                  <PackageCheck className="w-5 h-5" />
                  <span>ثبت نهایی سفارش ({formatToman(totals.finalTotal + deliveryFee)})</span>
                </button>
              </div>
            )}
          </div>

          {/* Summary Sidebar */}
          <aside className={`lg:col-span-4 space-y-4 ${panelClass}`}>
            <h2 className="text-base font-bold border-b border-current/15 pb-3">خلاصه سبد ({toFa(totals.itemCount)} کالا)</h2>
            <div className="space-y-2.5 max-h-60 overflow-y-auto">
              {cart.map((item) => {
                const p = PRODUCTS.find((x) => x.id === item.productId);
                if (!p) return null;
                return (
                  <div key={item.key} className="flex justify-between text-xs gap-2">
                    <span className="truncate">{p.name} × {toFa(item.qty)}</span>
                    <span className="tabular-nums shrink-0">{formatToman((p.salePrice ?? p.price) * item.qty)}</span>
                  </div>
                );
              })}
            </div>
            <div className="border-t border-current/15 pt-3 space-y-1.5 text-xs">
              <div className="flex justify-between">
                <span>هزینه ارسال</span>
                <span className="tabular-nums">{deliveryFee === 0 ? 'رایگان' : formatToman(deliveryFee)}</span>
              </div>
              {totals.discountAmount > 0 && (
                <div className="flex justify-between text-emerald-700 font-bold">
                  <span>تخفیف</span>
                  <span className="tabular-nums">- {formatToman(totals.discountAmount)}</span>
                </div>
              )}
              <div className="flex justify-between text-base font-extrabold pt-2 border-t border-current/15">
                <span>قابل پرداخت</span>
                <span className="tabular-nums">{formatToman(totals.finalTotal + deliveryFee)}</span>
              </div>
            </div>
          </aside>
        </div>
      )}
    </div>
  );
};
