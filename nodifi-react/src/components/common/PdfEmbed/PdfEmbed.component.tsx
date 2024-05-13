import { DownloadOutlined, ErrorOutlineOutlined } from '@mui/icons-material';
import { Button, Link, Stack, Typography } from '@mui/material';
import { format } from 'date-fns';

export interface PdfEmbedProps {
  file: string;
}

export const PdfEmbed = ({ file }: PdfEmbedProps) => {
  if (!file) {
    return (
      <Stack height={'100%'}>
        <Stack spacing={2} alignItems={'center'} py={4} sx={(theme) => ({ background: theme.palette.grey['100'] })}>
          <ErrorOutlineOutlined fontSize={'large'} color={'error'} />
          <Typography>The file you have requested could not be found or is not yet available.</Typography>
        </Stack>
      </Stack>
    );
  }
  return (
    <Stack height={'100%'}>
      <object data={file} type="application/pdf" height={'100%'}>
        <Stack spacing={2} alignItems={'center'} py={4} sx={(theme) => ({ background: theme.palette.grey['100'] })}>
          <Typography>This browser does not support PDFs. Please download the PDF to view it: </Typography>
          <Link href={file} target="_blank" download={`equifax-apply-report${format(new Date(), 'yyyyMMddss')}.pdf`}>
            <Button color="primary" variant="light" sx={{ width: 'max-content' }} startIcon={<DownloadOutlined />}>
              Download PDF
            </Button>
          </Link>
        </Stack>
      </object>
    </Stack>
  );
};
