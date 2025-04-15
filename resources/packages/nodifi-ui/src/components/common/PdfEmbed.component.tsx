import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Button, Link, Stack, Typography } from '@mui/material';

export interface PdfEmbedProps {
  file: string;
  filename: string;
}

export const PdfEmbed = ({ file, filename }: PdfEmbedProps) => {
  return (
    <Stack height={'100%'}>
      <object data={file} type="application/pdf" height={'100%'} data-testid={'pdf-embed'}>
        <Stack spacing={2} alignItems={'center'} py={4} sx={(theme) => ({ background: theme.palette.grey['100'] })}>
          <Typography>This browser does not support PDFs. Please download the PDF to view it: </Typography>
          <Link href={file} target="_blank" download={filename}>
            <Button color="primary" variant="light" sx={{ width: 'max-content' }} startIcon={<DownloadOutlined />}>
              Download PDF
            </Button>
          </Link>
        </Stack>
      </object>
    </Stack>
  );
};
