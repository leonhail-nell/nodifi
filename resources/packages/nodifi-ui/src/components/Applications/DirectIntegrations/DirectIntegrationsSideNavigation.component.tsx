import CheckOutlined from '@mui/icons-material/CheckOutlined';
import QuizOutlinedIcon from '@mui/icons-material/QuizOutlined';
import RuleOutlinedIcon from '@mui/icons-material/RuleOutlined';
import SendOutlinedIcon from '@mui/icons-material/SendOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { TabContext, TabList } from '@mui/lab';
import { Box, Divider, Stack, Tab, Typography } from '@mui/material';
import { useEffect, useMemo, useState } from 'react';
import { Link, useLocation, useParams } from 'react-router-dom';
import { Logo } from '../../../components';
import { LenderLogosFromSlug } from '../../../constants';
import { useApplication } from '../../../hooks';

export const DirectIntegrationsSideNavigation = () => {
  const { application } = useParams();
  const { data: applicationData, isSuccess } = useApplication(application);
  const [tabValue, setTabValue] = useState('');
  const location = useLocation();

  const tabs = useMemo(
    () => [
      {
        label: 'Validation',
        to: './validation',
        value: 'validation',
        icon: RuleOutlinedIcon,
      },
      {
        label: 'Lender Specific Data',
        to: './lender-specific-data',
        value: 'lender-specific-data',
        icon: QuizOutlinedIcon,
      },
      {
        label: 'Lender Submission',
        to: './lender-submission',
        value: 'lender-submission',
        icon: SendOutlinedIcon,
      },
    ],
    []
  );

  useEffect(() => {
    if (!tabValue) {
      setTabValue(tabs.find((tab) => location.pathname.includes(tab.value))?.value ?? 'validation');
    }
  }, [setTabValue, tabValue, tabs, location]);

  if (!isSuccess) {
    return null;
  }

  return (
    <Stack spacing={2}>
      <Stack
        spacing={2}
        width={230}
        sx={{
          position: 'sticky',
          top: 0,
        }}
      >
        <Stack>
          <Typography variant="h6" color="text.secondary">
            Lender
          </Typography>
          <Stack direction={'row'}>
            <Logo
              src={
                LenderLogosFromSlug[applicationData.activeLender] ?? `${import.meta.env.VITE_S3_URL}/img/no-image.png`
              }
              alt={'Primary Lender Logo'}
              maxHeight={42}
              maxWidth={160}
            />
          </Stack>
        </Stack>
        <Divider />

        <TabContext value={tabValue}>
          <TabList
            onChange={(_, value) => setTabValue(value)}
            sx={{
              width: 230,
              flexShrink: 0,
            }}
            orientation="vertical"
          >
            {tabs.map((tab, index) => (
              <Tab
                key={tab.value}
                sx={{
                  textTransform: 'none',
                  px: 0,
                  alignItems: 'start',
                  borderTop: tabs.length === index + 1 ? '1px solid' : 'none',
                  borderColor: 'divider',
                }}
                to={tab.to}
                value={tab.value}
                component={Link}
                label={
                  <Stack direction={'row'} spacing={1}>
                    <Box width={21} height={21}>
                      <tab.icon fontSize="small" />
                    </Box>
                    <Typography color="inherit" noWrap textOverflow={'ellipsis'} textAlign={'left'} width={160}>
                      {tab.label}
                    </Typography>
                    <Box width={21} height={21}>
                      {index < 2 ? (
                        <CheckOutlined fontSize="small" color="success" />
                      ) : (
                        <WarningAmber fontSize="small" color="warning" />
                      )}
                    </Box>
                  </Stack>
                }
              />
            ))}
          </TabList>
        </TabContext>
      </Stack>
    </Stack>
  );
};
