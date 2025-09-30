import Add from '@mui/icons-material/Add';
import PeopleOutlined from '@mui/icons-material/PeopleOutlined';
import PersonOutlined from '@mui/icons-material/PersonOutlined';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { useEffect, useMemo, useState } from 'react';
import { Link, Outlet, useNavigate, useParams } from 'react-router-dom';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
} from '../../../../../components';
import { useApplicants } from '../../../../../hooks';

export const AssetsAndLiabilitiesLayout = () => {
  const { person, application } = useParams();
  const { data: applicants, isFetching, isSuccess } = useApplicants(application, { useErrorBoundary: true });
  const [currentTab, setCurrentTab] = useState<string | false>(person ?? false);

  const navigate = useNavigate();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Add',
        onClick: () => {
          if (currentTab === 'household') {
            return navigate('./household/create');
          }

          return navigate(`./${currentTab}/create`);
        },
        icon: Add,
        variant: 'contained',
      },
    ];
  }, [currentTab, navigate]);

  useEffect(() => {
    if (isSuccess && !person && applicants.length > 1) {
      return setCurrentTab('household');
    }

    if (person) {
      setCurrentTab(person);
    }
  }, [isSuccess, applicants?.length, person]);

  if (isFetching) {
    <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Assets & Liabilities" actions={pageActions} />
      </PageHeader>

      <Stack spacing={3}>
        <Stack
          direction={'row'}
          justifyContent={'space-between'}
          sx={{
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
          }}
        >
          <Tabs value={currentTab} onChange={(_, value) => setCurrentTab(value)}>
            {isSuccess && applicants && applicants?.length > 1 && (
              <Tab
                key={'household'}
                label={
                  <Stack direction={'row'} alignItems={'center'} spacing={1}>
                    <PeopleOutlined />

                    <Stack alignItems={'self-start'} width={'100%'}>
                      <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                        Household
                      </Typography>
                    </Stack>
                  </Stack>
                }
                component={Link}
                to={'./household'}
                value={'household'}
              />
            )}
            {applicants?.map((applicant) => (
              <Tab
                key={applicant.id}
                label={
                  <Stack direction={'row'} alignItems={'center'} spacing={1}>
                    <PersonOutlined />

                    <Stack alignItems={'self-start'} width={'100%'}>
                      <Typography align={'left'} variant={'body2'} width={'100%'} noWrap textTransform={'capitalize'}>
                        {startCase(applicant.entity.name)}
                      </Typography>
                      {applicant.kind && (
                        <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                          {applicant.kind.name}
                        </Typography>
                      )}
                    </Stack>
                  </Stack>
                }
                component={Link}
                to={`./${applicant.entity.id}`}
                value={applicant.entity.id}
              />
            ))}
          </Tabs>
        </Stack>
      </Stack>

      <PageContent flexGrow={1}>
        <Outlet />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../expenses'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../income'),
        }}
      />
    </PageContainer>
  );
};
