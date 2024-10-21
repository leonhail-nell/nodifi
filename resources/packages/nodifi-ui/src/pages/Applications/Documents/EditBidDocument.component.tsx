import {
  BidDocumentEditorForm,
  EditBidSecondaryLenderDrawer,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledCard,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { BidDocumentEditorFormSchemaType, bidDocumentEditorFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { DescriptionOutlined, WarningAmber } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { FormProvider, useForm } from 'react-hook-form';

export const EditBidDocument = () => {
  const methods = useForm<BidDocumentEditorFormSchemaType>({
    resolver: zodResolver(bidDocumentEditorFormSchema),
    defaultValues: {},
    mode: 'onChange',
  });
  const [open] = useModal(Modal.EditBidSecondaryLenderDrawer);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Deal Enablement" to={'../../loan-details'} />
        <Stack justifyContent={'space-between'} direction={'row'}>
          <PageTitle title={'BID Document'} />
          <Button variant={'light'}>Export PDF</Button>
        </Stack>
      </PageHeader>

      <PageContent>
        <Stack direction={'row'} height={'auto'} spacing={2}>
          <Stack spacing={2}>
            <StyledCard sx={{ width: 350, height: 700 }}>
              <Typography>Primary Lender</Typography>
              <Typography variant={'small'}>Coming soon...</Typography>
            </StyledCard>

            <StyledCard sx={{ width: 350, height: 700 }}>
              <Typography>Secondary Lender</Typography>
              <Typography variant={'small'}>Coming soon...</Typography>
              <Button onClick={open}>Edit</Button>
            </StyledCard>
          </Stack>

          <Stack width={'100%'}>
            <StyledCard sx={{ borderBottomLeftRadius: 0, borderBottomRightRadius: 0 }}>
              <Stack direction={'row'} alignItems={'center'} spacing={10}>
                <Stack direction={'row'} alignItems={'center'} spacing={2}>
                  <WarningAmber fontSize={'small'} color={'warning'} />
                  <Typography variant={'h6'}>BID Document</Typography>
                </Stack>
                <Typography sx={(theme) => ({ color: theme.palette.warning.main })}>BID Document Not Sent</Typography>
              </Stack>
            </StyledCard>
            <StyledCard sx={{ borderTopLeftRadius: 0, borderTopRightRadius: 0, marginTop: -1 }}>
              <Stack spacing={2}>
                <FormProvider {...methods}>
                  <BidDocumentEditorForm hasPrimaryLender hasSecondaryLender />
                </FormProvider>
                <Divider />
                <Stack direction={'row'} justifyContent={'flex-end'} spacing={2}>
                  <LoadingButton variant={'light'}>Save Changes</LoadingButton>
                  <Button variant={'contained'} startIcon={<DescriptionOutlined fontSize={'small'} />}>
                    BID Document
                  </Button>
                </Stack>
              </Stack>
            </StyledCard>
          </Stack>
        </Stack>
      </PageContent>

      <EditBidSecondaryLenderDrawer />
    </PageContainer>
  );
};
