import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Divider, Typography } from '@mui/material';
import { EnumsCrm } from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  LogoUpload,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  TopSixLenders,
} from '../../components';
import { useCurrentUser, useDeleteLogo, useLenders, useUpdateTopSixLenders, useUploadLogo } from '../../hooks';
import { useNotifications } from '../../providers';
import { LogoUploadSchemaType, TopSixLenderSchemaType, logoUploadSchema, topSixLenderSchema } from '../../schemas';

export const GroupSettingsPage = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const { data: lenders } = useLenders();
  const { data: currentUser, isLoading } = useCurrentUser();
  const { mutate: updateTopSixLenders, isLoading: updatingTopSixIsLoading } = useUpdateTopSixLenders();
  const { mutate: uploadGroupLogo, isLoading: uploadingLogoIsLoading } = useUploadLogo();
  const { mutate: deleteGroupLogo } = useDeleteLogo();

  const { control, reset, handleSubmit, setValue } = useForm<LogoUploadSchemaType>({
    resolver: zodResolver(logoUploadSchema),
    defaultValues: {
      logoName: '',
      size: 0,
      type: '',
    },
    mode: 'onBlur',
  });

  const { control: topSixControl, handleSubmit: handleTopSixSubmit } = useForm<TopSixLenderSchemaType>({
    resolver: zodResolver(topSixLenderSchema),
    defaultValues: {
      lenderOne: '',
      lenderTwo: '',
      lenderThree: '',
      lenderFour: '',
      lenderFive: '',
      lenderSix: '',
    },
    values: {
      lenderOne: currentUser?.user?.defaultGroup?.topSixLenders?.[0] ?? '',
      lenderTwo: currentUser?.user?.defaultGroup?.topSixLenders?.[1] ?? '',
      lenderThree: currentUser?.user?.defaultGroup?.topSixLenders?.[2] ?? '',
      lenderFour: currentUser?.user?.defaultGroup?.topSixLenders?.[3] ?? '',
      lenderFive: currentUser?.user?.defaultGroup?.topSixLenders?.[4] ?? '',
      lenderSix: currentUser?.user?.defaultGroup?.topSixLenders?.[5] ?? '',
    },
    mode: 'onBlur',
  });

  const handleTopSixSave = useCallback(() => {
    handleTopSixSubmit((data) => {
      updateTopSixLenders(data, {
        onSuccess: () => addNotification({ title: 'Top six lenders successfully updated', severity: 'success' }),
        onError: () =>
          addNotification({
            title: 'Failed to update top six lenders',
            severity: 'error',
          }),
      });
    })();
  }, [addNotification, handleTopSixSubmit, updateTopSixLenders]);

  const handleLogoUpload = useCallback(
    (file: File) => {
      handleSubmit(
        () => {
          uploadGroupLogo(file, {
            onSuccess: () => addNotification({ title: 'Logo successfully uploaded', severity: 'success' }),
            onError: () => addNotification({ title: 'Failed to upload logo', severity: 'error' }),
          });
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, handleSubmit, uploadGroupLogo]
  );

  const handleLogoRemove = useCallback(() => {
    deleteGroupLogo(undefined, {
      onSuccess: () => addNotification({ title: 'Logo has been removed', severity: 'success' }),
      onError: () => addNotification({ title: 'Failed to remove logo', severity: 'error' }),
    });
  }, [addNotification, deleteGroupLogo]);

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack label={'Back'} buttonProps={{ onClick: () => navigate(-1) }} />
        <PageTitle title={'Group Settings'} />
      </PageHeader>
      <PageContent spacing={2} isLoading={isLoading}>
        <Box bgcolor={(theme) => theme.palette.grey[100]} p={3} borderRadius={2}>
          <Typography variant={'body2'}>{currentUser?.user?.defaultGroup?.name}</Typography>
        </Box>
        <TopSixLenders
          control={topSixControl}
          lenders={lenders?.map((lender) => lender.name) ?? []}
          handleSave={handleTopSixSave}
          updatingTopSixIsLoading={updatingTopSixIsLoading}
        />
        {currentUser?.user?.defaultGroup?.crm === EnumsCrm.NodifiCRM && (
          <>
            <Divider />
            <LogoUpload
              control={control}
              group={currentUser?.user?.defaultGroup}
              reset={reset}
              setValue={setValue}
              loading={uploadingLogoIsLoading}
              onSave={handleLogoUpload}
              onDelete={handleLogoRemove}
            />
          </>
        )}
      </PageContent>
    </PageContainer>
  );
};
