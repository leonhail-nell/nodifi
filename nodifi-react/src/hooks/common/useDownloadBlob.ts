import { useCallback, useEffect, useState } from 'react';

export type AllowedFormat = 'pdf' | 'docx';

export const useDownloadBlob = (blob: string, name: string, format: AllowedFormat = 'pdf') => {
  const [download, setDownload] = useState(false);

  if (!name && !format) {
    throw new Error('Please add name and format of the file');
  }

  const generate = useCallback(() => {
    setDownload(true);
  }, []);

  useEffect(() => {
    if (download) {
      const url = window.URL.createObjectURL(new Blob([blob]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `${name}.${format}`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      setDownload(false);
    }

    return () => {
      if (blob) {
        return window.URL.revokeObjectURL(blob);
      }
    };
  }, [blob, name, format, download, setDownload]);

  return generate;
};
