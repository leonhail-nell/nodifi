import EditOutlined from '@mui/icons-material/EditOutlined';
import { Button, Stack, Typography } from '@mui/material';
import {
  EditEnquirySummaryDrawer,
  EnquirySummaryContent,
  Modal,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  useEnquirySummary,
  useModal,
  useValidatedParams,
} from '@nodifi/ui';

const EnquirySummary = () => {
  const { application } = useValidatedParams('application');
  const { data, isLoading } = useEnquirySummary({ application });

  const [openEnquiryDrawer] = useModal(Modal.EditEnquirySummaryDrawer);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader sx={{ my: 2 }}>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} width={'100%'}>
          <Typography variant={'h4'}>Enquiry Summary</Typography>

          <Button
            variant={'text'}
            color={'primary'}
            size="small"
            onClick={openEnquiryDrawer}
            startIcon={<EditOutlined fontSize={'small'} />}
          >
            Edit
          </Button>
        </Stack>
      </PageHeader>

      <PageContent spacing={2}>
        {data && <EnquirySummaryContent summary={data} application={application} />}
      </PageContent>

      <EditEnquirySummaryDrawer />
    </PageContainer>
  );
};

export default EnquirySummary;
