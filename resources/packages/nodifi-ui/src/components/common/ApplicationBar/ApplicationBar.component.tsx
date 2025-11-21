import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import EventNoteOutlined from '@mui/icons-material/EventNoteOutlined';
import FactCheckOutlined from '@mui/icons-material/FactCheckOutlined';
import PersonAddAltOutlined from '@mui/icons-material/PersonAddAltOutlined';
import SmsOutlined from '@mui/icons-material/SmsOutlined';
import SummarizedOutlined from '@mui/icons-material/SummarizeOutlined';
import TaskOutlined from '@mui/icons-material/TaskOutlined';
import { Box, Button, Stack } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useApplication, useRouteHandle } from '../../../hooks';
import { ActionsContent } from './ActionsContent.component';
import { ApplicationAssignedTo } from './ApplicationAssignedTo.component';
import { ApplicationBarTab } from './ApplicationBarTab.component';
import { ApplicationStageAndStatus } from './ApplicationStageAndStatus.component';
import { IntroducerContent } from './IntroducerContent.component';
import { MarketingContent } from './MarketingContent.component';
import { ScratchContent } from './ScratchContent.component';
import { SMSContent } from './SMSContent.component';
import { SummaryContent } from './SummaryContent.component';
import { ToDoContent } from './ToDoContent.component';

const applicationBarTabs = {
  summary: {
    id: 'summary',
    name: 'Summary',
    icon: SummarizedOutlined,
  },
  actions: {
    id: 'actions',
    name: 'Actions',
    icon: TaskOutlined,
  },
  introducer: {
    id: 'introducer',
    name: 'Introducer',
    icon: PersonAddAltOutlined,
  },
  marketing: {
    id: 'marketing',
    name: 'Marketing',
    icon: CampaignOutlined,
  },
  todo: {
    id: 'todo',
    name: 'To Do',
    icon: FactCheckOutlined,
  },
  scratch: {
    id: 'scratch',
    name: 'Scratch',
    icon: EventNoteOutlined,
  },
  sms: {
    id: 'sms',
    name: 'SMS',
    icon: SmsOutlined,
  },
} as const;

export const ApplicationBar = () => {
  const { application } = useParams();
  const [currentTab, setCurrentTab] = useState<string>(applicationBarTabs.summary.id);
  const { context } = useRouteHandle();
  const { data: applicationData } = useApplication(application);
  const navigate = useNavigate();

  const applicationBarTabsByContext = useMemo(
    () => ({
      [paths.applications.path]: [
        applicationBarTabs.summary,
        applicationBarTabs.actions,
        // applicationBarTabs.introducer,
        // applicationBarTabs.todo,
        // applicationBarTabs.scratch,
        // applicationBarTabs.sms,
      ],
      [paths.individuals.path]: [
        applicationBarTabs.actions,
        // applicationBarTabs.marketing,
        // applicationBarTabs.scratch,
        // applicationBarTabs.sms,
      ],
      [paths.organisations.path]: [applicationBarTabs.actions, applicationBarTabs.scratch],
      [paths.groups.path]: [applicationBarTabs.scratch],
    }),
    []
  );

  const applicationBarContent = useMemo(() => {
    switch (currentTab) {
      case applicationBarTabs.summary.id:
        return <SummaryContent />;
      case applicationBarTabs.actions.id:
        return <ActionsContent />;
      case applicationBarTabs.introducer.id:
        return <IntroducerContent />;
      case applicationBarTabs.marketing.id:
        return <MarketingContent />;
      case applicationBarTabs.todo.id:
        return <ToDoContent />;
      case applicationBarTabs.scratch.id:
        return <ScratchContent />;
      case applicationBarTabs.sms.id:
        return <SMSContent />;
      default:
        return null;
    }
  }, [currentTab]);

  const applicationContext: TypeOfEnumsApplicationsApplicationFormType = useMemo(
    () => applicationData?.applicationFormType || 'individual',
    [applicationData]
  );

  if (!context || !applicationBarTabsByContext[context]) {
    return null;
  }

  return (
    <Stack
      direction={'row'}
      sx={(theme) => ({
        borderLeft: '1px solid',
        borderColor: theme.palette.grey[300],
        maxWidth: 352,
        minWidth: 352,
      })}
    >
      <Stack p={1} flexGrow={1} height={'100%'} overflow={'auto'}>
        <Stack
          alignContent={'center'}
          justifyContent={'center'}
          gap={1}
          sx={{ position: 'sticky', top: 0, backgroundColor: 'white', zIndex: 1 }}
          mb={2}
        >
          <ApplicationAssignedTo />
          <ApplicationStageAndStatus />
          <Box>
            <Button
              variant={'light'}
              onClick={() =>
                navigate(paths.applications.application[applicationContext].href(applicationData?.guid || ''))
              }
              sx={{ color: (theme) => theme.palette.primary.main, width: '100%' }}
            >
              Edit Application
            </Button>
          </Box>
        </Stack>

        {applicationBarContent}
      </Stack>

      <Stack
        justifyContent={'flex-start'}
        alignItems={'center'}
        height={'100%'}
        maxWidth={64}
        minWidth={64}
        p={1}
        sx={(theme) => ({ background: theme.palette.grey[50], borderLeft: `1px solid ${theme.palette.grey[300]}` })}
      >
        {applicationBarTabsByContext[context].map((tab) => (
          <ApplicationBarTab
            key={tab.id}
            id={tab.id}
            name={tab.name}
            icon={tab.icon}
            currentTab={currentTab}
            onClick={() => setCurrentTab(tab.id)}
          />
        ))}
      </Stack>
    </Stack>
  );
};
