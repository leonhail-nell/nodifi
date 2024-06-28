import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
} from '@/components';
import { usePeople } from '@/hooks';
import { Add, PeopleOutlined, PersonOutlined, Print } from '@mui/icons-material';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { useEffect, useMemo, useState } from 'react';
import { Link, Outlet, useNavigate, useParams } from 'react-router-dom';

export const AssetsAndLiabilitiesLayout = () => {
  const { person, application } = useParams();
  const { data: people, isFetching, isSuccess } = usePeople(application, { useErrorBoundary: true });
  const [currentTab, setCurrentTab] = useState<string | false>(person ?? false);

  const navigate = useNavigate();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Print',
        onClick: () => console.log('Please print'),
        icon: Print,
        variant: 'light',
      },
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
    if (isSuccess && !person) {
      return setCurrentTab('household');
    }

    if (person) {
      setCurrentTab(person);
    }
  }, [isSuccess, person]);

  if (isFetching) {
    <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Assets & Liabilities" actions={pageActions} />
      </PageHeader>

      <Stack flexGrow={1} spacing={3}>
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
            {people && people?.length > 1 && (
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
            {people?.map((person) => (
              <Tab
                key={person.id}
                label={
                  <Stack direction={'row'} alignItems={'center'} spacing={1}>
                    <PersonOutlined />

                    <Stack alignItems={'self-start'} width={'100%'}>
                      <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                        {person.name}
                      </Typography>
                      {person.kind && (
                        <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                          {person.kind.name}
                        </Typography>
                      )}
                    </Stack>
                  </Stack>
                }
                component={Link}
                to={`./${person.id}`}
                value={person.id}
              />
            ))}
          </Tabs>
        </Stack>
      </Stack>

      <PageContent>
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
