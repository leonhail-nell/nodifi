import Delete from '@mui/icons-material/Delete';
import Link from '@mui/icons-material/Link';
import MailOutline from '@mui/icons-material/MailOutline';
import Send from '@mui/icons-material/Send';
import {
  Autocomplete,
  Box,
  createFilterOptions,
  Divider,
  ListItem,
  ListItemIcon,
  ListItemText,
  ListSubheader,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  CheckButton,
  CheckButtonField,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { useClientPortalPeople, useSendClientPortalInvite } from '../../hooks';
import { useNotifications } from '../../providers';

export const ClientPortalConfiguration = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate, isPending } = useSendClientPortalInvite();
  const { data: peopleData } = useClientPortalPeople(application);
  const { addNotification } = useNotifications();

  const {
    control,
    watch,
    formState: { errors },
  } = useForm<{
    recipient: App.ClientPortal.Data.Responses.ClientPortalPeopleData | null;
    factFindAccess: string[];
  }>({
    defaultValues: {
      recipient: null,
      factFindAccess: [],
    },
  });

  const recipient = watch('recipient');

  const filterOptions = useMemo(
    () =>
      createFilterOptions({
        matchFrom: 'any',
        stringify: (option: App.ClientPortal.Data.Responses.ClientPortalPeopleData) =>
          `${option.name} ${option.email || ''}`,
      }),
    []
  );

  const handleSendInvite = useCallback(() => {
    if (!application || !recipient) {
      return console.error('Application ID is required to send an invite.', application);
    }

    mutate(
      {
        application,
        personId: recipient.id,
        factFind: true,
      },
      {
        onSuccess: () =>
          addNotification({
            severity: 'success',
            title: 'Client portal invite sent successfully.',
          }),
      }
    );
  }, [addNotification, application, mutate, recipient]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={'..'} label={'Application Summary'} />

        <PageTitle title={'Configure Client Portal Access'} />
      </PageHeader>

      <PageContent spacing={2}>
        <FieldWrapper
          fieldId={'recipient'}
          label={'Send To'}
          error={!!errors.recipient}
          errorMessage={errors.recipient?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'recipient'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  groupBy={(option) => option.name}
                  getOptionLabel={(option) => `${option.name} - ${option.email}`}
                  onChange={(_, data) => {
                    onChange(data || null);
                  }}
                  value={value}
                  options={peopleData ?? []}
                  filterOptions={filterOptions}
                  getOptionDisabled={(option) => !option.email}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  renderOption={({ key, ...optionProps }, { email, clientPortalAccessSent }) => (
                    <ListItem key={key} {...optionProps}>
                      <ListItemIcon sx={{ minWidth: 'unset', mr: 1 }}>
                        <MailOutline />
                      </ListItemIcon>
                      <ListItemText primary={email ? email : 'No email address entered.'} />
                      {clientPortalAccessSent && <Link color="primary" />}
                    </ListItem>
                  )}
                  renderGroup={(params) => (
                    <Box component={'li'} key={params.key}>
                      <ListSubheader>{params.group}</ListSubheader>
                      <ListItem sx={{ paddingLeft: 0 }}>{params.children}</ListItem>
                    </Box>
                  )}
                />
              )}
            />
          )}
        />

        <Divider />

        <LayoutGrid breakPoints={{ xs: 3 }} columnSpacing={2} sx={{ width: '100%' }}>
          <Stack spacing={2}>
            <Typography variant={'h3'}>Fact Find</Typography>

            <Typography color={'textSecondary'}>User can access the fact find portion of the portal.</Typography>
          </Stack>

          <LayoutGridItem breakPoints={{ xs: 9 }}>
            <CheckButtonField control={control} name={'factFindAccess'}>
              <CheckButton fullWidth title={'Enabled'} value={'enabled'} />
            </CheckButtonField>
          </LayoutGridItem>
        </LayoutGrid>

        <Divider />

        {/* THIS WILL BE INCLUDED IN A FUTURE UPDATE
        <LayoutGrid breakPoints={{ xs: 3 }} columnSpacing={2} sx={{ width: '100%' }}>
          <Stack spacing={2}>
            <Typography variant={'h3'}>Bank Statements</Typography>

            <Typography color={'textSecondary'}>
              Setup multiple bank statement collection requests for an application
            </Typography>

            <Typography color={'textSecondary'}>
              Each request can contain up to 2 individuals or a single business entity.
            </Typography>
          </Stack>

          <LayoutGridItem breakPoints={{ xs: 9 }}>
            <></>
          </LayoutGridItem>
        </LayoutGrid> */}
      </PageContent>

      <PageActions
        {...(recipient?.clientPortalAccessSent && {
          primaryAction: {
            text: 'Save Changes',
            onClick: () => console.log('Save Changes clicked'),
            buttonProps: {
              variant: 'light',
            },
          },
        })}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
          buttonProps: {
            variant: 'light',
            color: 'secondary',
          },
        }}
        tertiaryAction={{
          text: 'Revoke Access',
          onClick: () => console.log('Revoke Access clicked'),
          buttonProps: {
            variant: 'text',
            color: 'error',
            startIcon: <Delete />,
          },
        }}
        quaternaryAction={{
          text: 'Send Invite',
          onClick: handleSendInvite,
          buttonProps: {
            disabled: !recipient,
            startIcon: <Send />,
            loading: isPending,
          },
        }}
      />
    </PageContainer>
  );
};
