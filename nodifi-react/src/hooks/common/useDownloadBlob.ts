import { useCallback, useEffect, useState } from 'react';

export type AllowedFormat = 'pdf' | 'docx';

export const useDownloadBlob = (blob: string | Blob, name: string, format: AllowedFormat = 'pdf') => {
  const [download, setDownload] = useState(false);

  if (!name && !format) {
    throw new Error('Please add name and format of the file');
  }

  const generate = useCallback(() => {
    setDownload(true);
  }, []);

  useEffect(() => {
    const url = window.URL.createObjectURL(new Blob([blob]));
    if (download) {
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `${name}.${format}`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      setDownload(false);
    }
    return () => window.URL.revokeObjectURL(url);
  }, [blob, name, format, download, setDownload]);

  return generate;
};
