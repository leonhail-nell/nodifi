import { useDownloadBlob } from '@/hooks';
import { DownloadOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useEffect, useState } from 'react';

export interface PdfEmbedProps {
  filename: string;
  data: Blob;
}

export const PdfEmbed = ({ data, filename }: PdfEmbedProps) => {
  const [url, setUrl] = useState('');
  const downloadBlob = useDownloadBlob(data, `${filename}-${format(new Date(), 'yyyyMMddss')}`);

  const handleExport = useCallback(async () => {
    downloadBlob();
  }, [downloadBlob]);

  useEffect(() => {
    if (data) {
      setUrl(window.URL.createObjectURL(new Blob([data], { type: 'application/pdf' })));
    }
  }, [data]);

  return (
    <Stack height={'100%'}>
      <object data={url} type="application/pdf" height={'100%'}>
        <Stack spacing={2} alignItems={'center'} py={4} sx={(theme) => ({ background: theme.palette.grey['100'] })}>
          <Typography>This browser does not support PDFs. Please download the PDF to view it: </Typography>
          <Button
            onClick={handleExport}
            color="primary"
            variant="light"
            sx={{ width: 'max-content' }}
            startIcon={<DownloadOutlined />}
          >
            Download PDF
          </Button>
        </Stack>
      </object>
    </Stack>
  );
};
