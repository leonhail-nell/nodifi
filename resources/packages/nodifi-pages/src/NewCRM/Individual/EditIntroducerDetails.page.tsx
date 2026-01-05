import BusinessOutlinedIcon from '@mui/icons-material/BusinessOutlined';
import CancelOutlinedIcon from '@mui/icons-material/CancelOutlined';
import SendOutlinedIcon from '@mui/icons-material/SendOutlined';
import { Box, Button, Checkbox, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import {
  ArchiveIndividualDialog,
  FieldWrapper,
  IconTile,
  KeyValue,
  LayoutGrid,
  LayoutGridItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const EditIntroducerDetails = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack title={'Back'} to={'../'} />
        <PageTitle title={'Edit Introducer Details'} />
      </PageHeader>
      <PageContent>
        <Stack spacing={1}>
          <Stack spacing={1} direction={'row'} alignItems={'center'}>
            <IconTile
              icon={BusinessOutlinedIcon}
              bgColour={'grey.200'}
              iconColour={'primary'}
              width={'32px'}
              height={'32px'}
              iconSize="small"
            />
            <KeyValue keyText={'Organisation'} valueText={'Ultimo Accounting'} />
          </Stack>
          <Stack>
            <Typography variant={'label'}>Role</Typography>
            <Typography variant={'small'}>
              When enabled, support are the contact point for the introducer on an introduced deal, they can not
              introduce a deal unless they are also an introducer.
            </Typography>
            <Stack direction={'row'} spacing={2}>
              <FormControlLabel control={<Checkbox />} label="Introducer" />
              <FormControlLabel control={<Checkbox />} label="Introducer Support" />
            </Stack>
          </Stack>
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper fieldId="Phone" label={'Phone'} renderField={() => <TextField />} />
            <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
              <FieldWrapper fieldId="Email" label={'Email'} renderField={() => <TextField />} />
            </LayoutGridItem>
          </LayoutGrid>
          <Box
            p={2}
            sx={{
              backgroundColor: 'grey.50',
            }}
          >
            <Typography variant={'h6'}>Portal Account</Typography>
            <Stack direction={'row'} spacing={3} justifyContent={'space-between'}>
              <KeyValue keyText={'Last Login'} valueText={'01/01/2020 at 10:31am'} />
              <KeyValue keyText={'Account Status'} valueText={'Pending'} sx={{ flexGrow: 1 }} />
              <Button
                variant={'light'}
                startIcon={<CancelOutlinedIcon />}
                color={'error'}
                size={'small'}
                onClick={() => {}}
              >
                Disable Account
              </Button>
              <Button
                variant={'light'}
                startIcon={<SendOutlinedIcon />}
                color={'primary'}
                size={'small'}
                onClick={() => {}}
              >
                Create Account
              </Button>
            </Stack>
          </Box>
        </Stack>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => {},
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../`),
        }}
      />
      <ArchiveIndividualDialog />
    </PageContainer>
  );
};

export default EditIntroducerDetails;
