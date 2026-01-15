import EditOutlined from '@mui/icons-material/EditOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { EnquirySummaryContent, PageContainer, PageContent, PageHeader, useGetDealEnquirySummary } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const EnquirySummary = () => {
  const { application } = useParams();
  const { data } = useGetDealEnquirySummary({ guid: application });

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader sx={{ my: 2 }}>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} width={'100%'}>
          <Typography variant={'h4'}>Enquiry Summary</Typography>

          <Button variant={'text'} color={'primary'} size="small" startIcon={<EditOutlined fontSize={'small'} />}>
            Edit
          </Button>
        </Stack>
      </PageHeader>

      <PageContent spacing={2}>
        <EnquirySummaryContent summary={data} />
      </PageContent>
    </PageContainer>
  );
};

export default EnquirySummary;
