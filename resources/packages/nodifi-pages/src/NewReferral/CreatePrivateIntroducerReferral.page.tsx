import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import Send from '@mui/icons-material/Send';
import { Divider, ListItem, ListItemText, Stack } from '@mui/material';
import { marketplace as marketplacePaths } from '@nodifi/paths/shared/marketplace.paths';
import {
  CreateReferralForm,
  CreateReferralSchemaType,
  CreateReferringPartnerForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  createReferralSchema,
  useCreateReferral,
  useGetGroupIntroducers,
  useGetGroupReferrers,
  useGetPrivateIntroducerGroups,
  useGetReferralPartners,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreatePrivateIntroducerReferral = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: createReferral, isPending } = useCreateReferral();
  const [files, setFiles] = useState<File[]>([]);
  const { data: afxGroups, isFetching: isAfxFetching } = useGetReferralPartners({ throwOnError: false });
  const { data: introducerGroups, isFetching: isPiFetching } = useGetPrivateIntroducerGroups({ throwOnError: false });

  const groupList = useMemo(
    () => [...(introducerGroups ?? []), ...(afxGroups ?? [])].sort((a, b) => a.name.localeCompare(b.name)),
    [introducerGroups, afxGroups]
  );

  const isFetching = isAfxFetching || isPiFetching;

  const afxGroupIds = useMemo(() => new Set((afxGroups ?? []).map((group) => group.id)), [afxGroups]);

  const isAFXGroup = useCallback((id: string) => afxGroupIds.has(id), [afxGroupIds]);

  const renderGroupOption = useCallback(
    (props: React.HTMLAttributes<HTMLLIElement> & { key: string }, option: App.Data.Groups.GroupListData) => {
      const { key, ...restProps } = props;

      return (
        <ListItem key={key} {...restProps} disablePadding>
          <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} sx={{ width: '100%' }}>
            <ListItemText primary={option.name} />
            {isAFXGroup(option.id) && (
              <img src="/assets/img/afx-logo-small.svg" alt="AFX" style={{ height: 13, flexShrink: 0 }} />
            )}
          </Stack>
        </ListItem>
      );
    },
    [isAFXGroup]
  );

  const methods = useForm<CreateReferralSchemaType>({
    defaultValues: {
      createReferringPartnerForm: {
        groupId: '',
        referredById: '',
      },
      createReferralForm: {
        loanAmount: '',
        isForBusiness: undefined,
        loanPurpose: '',
        isNovatedLease: false,
        employerName: '',
        submissionNotes: '',
        firstName: '',
        lastName: '',
        mobileNumber: '',
        email: '',
        hasClientsConsent: false,
      },
    },
    resolver: zodResolver(createReferralSchema),
    mode: 'onBlur',
  });

  const { handleSubmit, control } = methods;

  const groupId = useWatch({ control: control, name: 'createReferringPartnerForm.groupId' });

  const { data: referrersList } = useGetGroupReferrers(groupId, { enabled: isAFXGroup(groupId) });
  const { data: introducerList } = useGetGroupIntroducers(groupId, { enabled: !isAFXGroup(groupId) });

  const handleSubmitReferral = useCallback(() => {
    handleSubmit(
      (data) => {
        createReferral(
          {
            ...data.createReferringPartnerForm,
            ...data.createReferralForm,
            files,
          },
          {
            onSuccess: (data) =>
              navigate(marketplacePaths.marketplace.owned.referrals.referral.href(data.applicationGuid)),
            onError: () =>
              addNotification({
                title: 'Failed to create referral',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, createReferral, navigate, addNotification, files]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle icon={ForwardToInbox} title={'New Referral'} />
      </PageHeader>

      <PageContent spacing={1}>
        <FormProvider {...methods}>
          <CreateReferringPartnerForm
            groupsFetching={isFetching}
            referrersList={(isAFXGroup(groupId) ? referrersList : introducerList) ?? []}
            groupListData={groupList}
            renderGroupOption={renderGroupOption}
          />
          <Divider />
          <CreateReferralForm files={files} onFilesChange={setFiles} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Submit Referral',
          onClick: handleSubmitReferral,
          buttonProps: {
            loading: isPending,
            startIcon: <Send />,
          },
        }}
      />
    </PageContainer>
  );
};

export default CreatePrivateIntroducerReferral;
