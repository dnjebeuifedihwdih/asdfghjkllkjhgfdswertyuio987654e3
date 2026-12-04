import React, { useState } from 'react';
import JSZip from 'jszip';
import { Check, Download, Loader2 } from 'lucide-react';
import { toFa } from '../utils';
import { WP_THEME_BUNDLE } from '../wpThemeBundleData';

interface ThemeDownloadButtonProps {
  className?: string;
  label?: string;
}

export const ThemeDownloadButton: React.FC<ThemeDownloadButtonProps> = ({
  className = '',
  label = 'دانلود قالب وردپرس + ووکامرس + المنتور (.zip)',
}) => {
  const [status, setStatus] = useState<'idle' | 'building' | 'done' | 'error'>('idle');
  const [progress, setProgress] = useState(0);
  const [infoText, setInfoText] = useState('');

  const handleDownload = async () => {
    if (status === 'building') return;
    setStatus('building');
    setProgress(5);
    setInfoText('در حال آماده‌سازی فایل‌های قالب...');

    try {
      const zip = new JSZip();

      // 1. Add all 42 PHP, CSS, JS, and README files directly from compiled bundle manifest
      for (const tf of WP_THEME_BUNDLE.textFiles) {
        zip.file(tf.path, tf.content);
      }
      setProgress(25);

      // 2. Fetch and embed all real studio photos into arka-beauty/assets/images & screenshot.jpg
      const totalImgs = WP_THEME_BUNDLE.imageFiles.length;
      for (let i = 0; i < totalImgs; i++) {
        const imgEntry = WP_THEME_BUNDLE.imageFiles[i];
        setInfoText(`بسته‌بندی تصاویر استودیو (${toFa(i + 1)} از ${toFa(totalImgs)})...`);

        const imgRes = await fetch(imgEntry.url, { credentials: 'same-origin' });
        if (!imgRes.ok) {
          throw new Error(`عدم دسترسی به تصویر ${imgEntry.zipPath}`);
        }
        const imgBlob = await imgRes.blob();
        if (imgBlob.type.includes('text/html') || imgBlob.size < 10_000) {
          throw new Error(`فایل تصویر نامعتبر: ${imgEntry.zipPath}`);
        }
        zip.file(imgEntry.zipPath, imgBlob);
        setProgress(25 + Math.round(((i + 1) / totalImgs) * 58));
      }

      setInfoText('در حال فشرده‌سازی نهایی بسته وردپرس...');
      const finalBlob = await zip.generateAsync(
        {
          type: 'blob',
          compression: 'DEFLATE',
          compressionOptions: { level: 6 },
        },
        (meta) => {
          setProgress(83 + Math.round((meta.percent / 100) * 17));
        }
      );

      if (finalBlob.size < 5_000_000) {
        throw new Error('حجم فایل نهایی کامل نیست');
      }

      triggerBrowserSave(finalBlob, 'arka-beauty-wp-theme.zip');
      const mb = (finalBlob.size / (1024 * 1024)).toFixed(1);
      const totalFiles = WP_THEME_BUNDLE.textFiles.length + totalImgs;
      setInfoText(`بسته کامل دانلود شد (${mb} MB · ${toFa(totalFiles)} فایل)`);
      setProgress(100);
      setStatus('done');
      window.setTimeout(() => setStatus('idle'), 5500);
    } catch (err) {
      setStatus('error');
      setInfoText(err instanceof Error ? err.message : 'خطا در آماده‌سازی فایل');
      window.setTimeout(() => setStatus('idle'), 4500);
    }
  };

  return (
    <button
      type="button"
      onClick={handleDownload}
      disabled={status === 'building'}
      className={className}
    >
      {status === 'building' ? (
        <>
          <Loader2 className="w-3.5 h-3.5 animate-spin shrink-0" />
          <span>{infoText || `در حال ساخت بسته (${toFa(progress)}٪)...`}</span>
        </>
      ) : status === 'done' ? (
        <>
          <Check className="w-3.5 h-3.5 shrink-0" />
          <span>{infoText || 'فایل کامل قالب دانلود شد'}</span>
        </>
      ) : status === 'error' ? (
        <>
          <Download className="w-3.5 h-3.5 shrink-0" />
          <span>{infoText || 'تلاش مجدد دانلود قالب'}</span>
        </>
      ) : (
        <>
          <Download className="w-3.5 h-3.5 shrink-0" />
          <span>{label}</span>
        </>
      )}
    </button>
  );
};

function triggerBrowserSave(blob: Blob, filename: string): void {
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  a.style.display = 'none';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  window.setTimeout(() => URL.revokeObjectURL(url), 15_000);
}
