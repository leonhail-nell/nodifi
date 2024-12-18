import { isValidFileType, VALID_FILE_TYPES } from '@/utils';
import { useCallback } from 'react';

type DownloadOptions = {
  data: Blob;
  filename: string;
};

export const useDownload = () => {
  const download = useCallback(({ data, filename }: DownloadOptions) => {
    if (!isValidFileType(data.type)) {
      throw Error('Unsupported file type');
    }

    const url = window.URL.createObjectURL(data);
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `${filename}.${VALID_FILE_TYPES[data.type]}`);
    document.body.appendChild(link);
    link.click();

    setTimeout(() => {
      document.body.removeChild(link);
      window.URL.revokeObjectURL(url);
    }, 100);
  }, []);

  return { download };
};
