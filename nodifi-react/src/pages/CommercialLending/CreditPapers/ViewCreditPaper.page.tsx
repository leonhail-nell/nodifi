import { NavigationBack, PageHeader, PageTitle, PageTitleProps, PdfEmbed } from '@/components';
import { DownloadOutlined } from '@mui/icons-material';
import { Box } from '@mui/material';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

export const ViewCreditPaper = () => {
  const navigate = useNavigate();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Download Pdf',
        onClick: () => console.log('download'),
        icon: DownloadOutlined,
        variant: 'light',
      },
    ];
  }, []);

  return (
    <Box height={'100%'}>
      <PageHeader paddingLeft={3} paddingRight={3}>
        <NavigationBack label="Papers" buttonProps={{ onClick: () => navigate('../') }} />

        <PageTitle title="${Credit Paper Name}" actions={pageActions} />
      </PageHeader>

      <PdfEmbed file={'/assets/credit-paper-example.pdf'} />
    </Box>
  );
};
