import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Divider, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  GroupThemeSettings,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  TopSixLenders,
} from '../../components';
import { useCurrentUser, useLenders, useUpdateTopSixLenders } from '../../hooks';
import { useNotifications } from '../../providers';
import { TopSixLenderSchemaType, topSixLenderSchema } from '../../schemas';

export const GroupSettingsPage = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const { data: lenders } = useLenders();
  const { data: currentUser, isLoading } = useCurrentUser();
  const { mutate: updateTopSixLenders, isLoading: updatingTopSixIsLoading } = useUpdateTopSixLenders();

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

        <Divider />

        <GroupThemeSettings hideLoginHeroImage={currentUser?.user.defaultGroup?.hasIntroducerPlatform} />
      </PageContent>
    </PageContainer>
  );
};
export default GroupSettingsPage;
