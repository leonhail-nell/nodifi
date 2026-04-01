import { zodResolver } from '@hookform/resolvers/zod';
import BlockOutlinedIcon from '@mui/icons-material/BlockOutlined';
import BusinessOutlinedIcon from '@mui/icons-material/BusinessOutlined';
import CancelOutlinedIcon from '@mui/icons-material/CancelOutlined';
import RestartAltIcon from '@mui/icons-material/RestartAlt';
import SendOutlinedIcon from '@mui/icons-material/SendOutlined';
import { Box, Button, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsPortalAccountStatus } from '@nodifi/types';
import {
  CheckboxField,
  editIndividualIntroducerSchema,
  EditIndividualIntroducerSchemaType,
  FieldWrapper,
  IconTile,
  KeyValue,
  LayoutGrid,
  LayoutGridItem,
  MaskedPhoneField,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useCreateIndividualIntroducerAccount,
  useDisableIndividualIntroducer,
  useDisableIndividualIntroducerAccount,
  useEnableIndividualIntroducerAccount,
  useGetIndividualIntroducers,
  useNotifications,
  useResendIndividualIntroducerInvite,
  useUpdateIndividualIntroducer,
} from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLocation, useParams } from 'react-router';
import { useNavigate } from 'react-router-dom';

const EditIntroducerDetails = () => {
  const { individual, introducer } = useParams();
  const location = useLocation();
  const { data, isSuccess, isLoading: isGetLoading } = useGetIndividualIntroducers(individual, { throwOnError: true });
  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const isSoleTrader = useMemo(() => location.state?.isSoleTrader, [location.state]);
  const backLink = useMemo(() => {
    if (location.state?.isSoleTrader) {
      return '../../sole-trader';
    }

    return paths.individuals.individual.introducer.introducer.href(individual, introducer);
  }, [location.state, individual, introducer]);

  const introducerData = useMemo(
    () =>
      isSoleTrader
        ? data?.soleTraderIntroducerGroup
          ? data?.soleTraderIntroducerGroup
          : null
        : data?.introducerUsers
          ? data.introducerUsers.find((user) => user.id === introducer)
          : null,
    [data, introducer, isSoleTrader]
  );

  const methods = useForm<EditIndividualIntroducerSchemaType>({
    mode: 'onBlur',
    resolver: zodResolver(editIndividualIntroducerSchema),
    defaultValues: {
      introducer: false,
      introducerSupport: false,
      email: '',
      phone: '',
    },
    ...(introducerData && {
      values: {
        introducer: introducerData.roles.includes('Introducer'),
        introducerSupport: introducerData.roles.includes('Support'),
        email: introducerData.introducerEmail,
        phone: introducerData.introducerPhone,
      },
    }),
  });

  const {
    handleSubmit,
    register,
    control,
    formState: { errors, isValid },
  } = methods;

  const { mutate: updateIntroducer, isPending: isUpdating } = useUpdateIndividualIntroducer();
  const { mutate: createAccount, isPending: isCreatingAccount } = useCreateIndividualIntroducerAccount();
  const { mutate: disableAccount, isPending: isDisablingAccount } = useDisableIndividualIntroducerAccount();
  const { mutate: resendInvite, isPending: isResendingInvite } = useResendIndividualIntroducerInvite();
  const { mutate: enableAccount, isPending: isEnablingAccount } = useEnableIndividualIntroducerAccount();
  const { mutate: disableIntroducer, isPending: isDisablingIntroducer } = useDisableIndividualIntroducer();

  const showCreateAccountButton = useMemo(
    () => introducerData?.portalAccountStatus === CrmEnumsPortalAccountStatus.Unprovisioned,
    [introducerData?.portalAccountStatus]
  );

  const showDisableAccountButton = useMemo(
    () =>
      introducerData?.portalAccountStatus === CrmEnumsPortalAccountStatus.Enabled ||
      introducerData?.portalAccountStatus === CrmEnumsPortalAccountStatus.Created,
    [introducerData?.portalAccountStatus]
  );

  const showResendInviteButton = useMemo(
    () => introducerData?.portalAccountStatus === CrmEnumsPortalAccountStatus.Created,
    [introducerData?.portalAccountStatus]
  );

  const showReEnableAccountButton = useMemo(
    () => introducerData?.portalAccountStatus === CrmEnumsPortalAccountStatus.Disabled,
    [introducerData?.portalAccountStatus]
  );

  const disableAccountMutation = useMemo(
    () => !introducerData?.roles.includes('Introducer') && !introducerData?.roles.includes('Support'),
    [introducerData]
  );

  const showDisableIntroducerButton = useMemo(
    () => introducerData?.roles.includes('Introducer') || introducerData?.roles.includes('Support'),
    [introducerData]
  );

  const handleSave = useCallback(() => {
    if (!individual || !introducer) {
      addNotification({
        description: 'Missing individual or introducer id.',
        severity: 'error',
      });
      return;
    }
    handleSubmit((data) => {
      updateIntroducer(
        {
          individual,
          introducer,
          data,
        },
        {
          onSuccess: () => {
            addNotification({
              description: 'Successfully updated introducer details.',
              severity: 'success',
            });
            navigate(backLink);
          },
          onError: (error) => {
            addNotification({
              description: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
    })();
  }, [individual, introducer, handleSubmit, navigate, updateIntroducer, addNotification, backLink]);

  const handleCreateAccount = useCallback(() => {
    if (!individual || !introducer) return;

    handleSubmit((data) => {
      updateIntroducer(
        { individual, introducer, data },
        {
          onSuccess: () => {
            addNotification({
              description: 'Successfully updated introducer details.',
              severity: 'success',
            });
            createAccount(
              { individual, introducer },
              {
                onSuccess: () => {
                  addNotification({
                    description: 'Successfully created introducer account.',
                    severity: 'success',
                  });
                },
                onError: (error) => {
                  addNotification({
                    description: getServerError(error),
                    severity: 'error',
                  });
                },
              }
            );
          },
          onError: (error) => {
            addNotification({
              description: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
    })();
  }, [individual, introducer, handleSubmit, updateIntroducer, createAccount, addNotification]);

  const handleDisableAccount = useCallback(() => {
    if (individual && introducer)
      disableAccount(
        { individual, introducer },
        {
          onSuccess: () => {
            addNotification({
              description: 'Successfully disabled introducer account.',
              severity: 'success',
            });
          },
          onError: (error) => {
            addNotification({
              description: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
  }, [disableAccount, individual, introducer, addNotification]);

  const handleResendInvite = useCallback(() => {
    if (individual && introducer)
      resendInvite(
        { individual, introducer },
        {
          onSuccess: () => {
            addNotification({
              description: 'Successfully re-sent introducer invite.',
              severity: 'success',
            });
          },
          onError: (error) => {
            addNotification({
              description: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
  }, [resendInvite, individual, introducer, addNotification]);

  const handleReEnableAccount = useCallback(() => {
    if (individual && introducer)
      enableAccount(
        { individual, introducer },
        {
          onSuccess: () => {
            addNotification({
              description: 'Successfully re-enabled introducer account.',
              severity: 'success',
            });
          },
          onError: (error) => {
            addNotification({
              description: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
  }, [enableAccount, individual, introducer, addNotification]);

  const handleDisableIntroducer = useCallback(() => {
    if (individual && introducer) {
      disableIntroducer(
        { individual, introducer },
        {
          onSuccess: () => {
            addNotification({
              description: 'Successfully disabled introducer.',
              severity: 'success',
            });
            navigate(backLink);
          },
          onError: (error) => {
            addNotification({
              description: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
    }
  }, [disableIntroducer, individual, introducer, addNotification, navigate, backLink]);

  if (isGetLoading || !isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack title={'Back'} to={backLink} />
        <PageTitle title={'Edit Introducer Details'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <Stack spacing={1} direction={'row'} alignItems={'center'}>
              <IconTile
                icon={BusinessOutlinedIcon}
                bgColour={'grey.200'}
                iconColour={'primary'}
                width={'32px'}
                height={'32px'}
                iconSize="small"
              />
              <KeyValue keyText={'Organisation'} valueText={introducerData?.organisationName ?? ''} />
            </Stack>
            <Stack>
              <Typography variant={'label'}>Role</Typography>
              <Typography variant={'small'}>
                When enabled, support are the contact point for the introducer on an introduced deal, they can not
                introduce a deal unless they are also an introducer.
              </Typography>
              <Stack direction={'row'} spacing={2}>
                <FormControlLabel control={<CheckboxField name="introducer" control={control} />} label="Introducer" />
                <FormControlLabel
                  control={<CheckboxField name="introducerSupport" control={control} />}
                  label="Support"
                />
              </Stack>
            </Stack>
            <LayoutGrid container columnSpacing={2}>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
                <FieldWrapper
                  fieldId="email"
                  label="Email"
                  error={!!errors.email}
                  errorMessage={errors.email?.message}
                  renderField={(error) => (
                    <TextField {...register('email')} fullWidth error={error} disabled={introducerData?.isAfx} />
                  )}
                />
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
                <FieldWrapper
                  fieldId="phone"
                  label="Phone"
                  error={!!errors.phone}
                  errorMessage={errors.phone?.message}
                  renderField={(error) => (
                    <MaskedPhoneField
                      name="phone"
                      control={control}
                      fullWidth
                      error={error}
                      disabled={introducerData?.isAfx}
                    />
                  )}
                />
              </LayoutGridItem>
            </LayoutGrid>

            <Box
              p={2}
              sx={{
                backgroundColor: 'grey.50',
              }}
            >
              <Typography variant={'h6'}>Portal Account</Typography>
              {showCreateAccountButton ? (
                <Stack direction={'row'} spacing={3} justifyContent={'space-between'} alignItems={'center'}>
                  <Typography sx={{ flexGrow: 1 }}>
                    Portal accounts will be setup using the current email address for the introducer.
                  </Typography>
                  <Button
                    variant={'light'}
                    startIcon={<SendOutlinedIcon />}
                    color={'primary'}
                    onClick={handleCreateAccount}
                    loading={isCreatingAccount}
                    disabled={!isValid || disableAccountMutation}
                    sx={{ whiteSpace: 'nowrap' }}
                  >
                    Create Account
                  </Button>
                </Stack>
              ) : (
                <Stack direction={'row'} spacing={3} justifyContent={'space-between'} alignItems={'center'}>
                  <KeyValue keyText={'Last Login'} valueText={'—'} />
                  <KeyValue
                    keyText={'Account Status'}
                    valueText={introducerData?.portalAccountStatus}
                    sx={{ flexGrow: 1 }}
                  />
                  <Stack direction={'row'} spacing={1}>
                    {showDisableAccountButton && (
                      <Button
                        variant={'light'}
                        startIcon={<CancelOutlinedIcon />}
                        color={'error'}
                        onClick={handleDisableAccount}
                        loading={isDisablingAccount}
                        disabled={disableAccountMutation}
                        sx={{ whiteSpace: 'nowrap' }}
                      >
                        Disable Account
                      </Button>
                    )}
                    {showResendInviteButton && (
                      <Button
                        variant={'light'}
                        startIcon={<SendOutlinedIcon />}
                        color={'primary'}
                        onClick={handleResendInvite}
                        loading={isResendingInvite}
                        disabled={disableAccountMutation}
                        sx={{ whiteSpace: 'nowrap' }}
                      >
                        Re-Send Invite
                      </Button>
                    )}
                    {showReEnableAccountButton && (
                      <Button
                        variant={'light'}
                        startIcon={<RestartAltIcon />}
                        color={'success'}
                        onClick={handleReEnableAccount}
                        loading={isEnablingAccount}
                        disabled={disableAccountMutation}
                        sx={{ whiteSpace: 'nowrap' }}
                      >
                        Re-Enable Account
                      </Button>
                    )}
                  </Stack>
                </Stack>
              )}
            </Box>
          </Stack>
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isUpdating,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.individuals.individual.introducer.introducer.href(individual, introducer)),
        }}
        {...(showDisableIntroducerButton && {
          tertiaryAction: {
            icon: BlockOutlinedIcon,
            text: 'Disable Introducer',
            onClick: handleDisableIntroducer,
            buttonProps: {
              color: 'error',
              loading: isDisablingIntroducer,
            },
          },
        })}
      />
    </PageContainer>
  );
};

export default EditIntroducerDetails;
