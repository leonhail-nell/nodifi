import { AssetsAndLiabilitiesTable } from '@/components';
import { PeopleOutlined } from '@mui/icons-material';
import { Stack, StackProps, Tab, Tabs, Typography } from '@mui/material';
import { ReactNode, memo, useEffect, useMemo, useState } from 'react';

type AssetsAndLiabilitiesProps = {
  applicants?: App.Enablement.Data.Responses.ApplicationData['applicants'];
  assetsLiabilities?: App.Enablement.Data.Responses.ApplicationData['assetsLiabilities'];
};

interface TabPanelProps extends StackProps {
  children?: ReactNode;
  currentTab: string | null;
  value: string;
}

const TabPanel = memo(({ children, currentTab, value, ...rest }: TabPanelProps) => {
  return (
    <Stack role="tabpanel" hidden={currentTab !== value} id={value} aria-labelledby={value} {...rest}>
      {currentTab === value && children}
    </Stack>
  );
});

export const AssetsAndLiabilitiesReadOnly = ({ applicants, assetsLiabilities }: AssetsAndLiabilitiesProps) => {
  const [currentTab, setCurrentTab] = useState<string | null>(null);

  const applicantTabs = useMemo(() => {
    if (!applicants || !assetsLiabilities) return <></>;

    return applicants?.length > 1 ? (
      <>
        <Tab
          value={assetsLiabilities.household?.id}
          label={
            <Stack direction={'row'} spacing={1}>
              <PeopleOutlined />
              <Typography>{assetsLiabilities.household?.name}</Typography>
            </Stack>
          }
        />
        <Tab
          value={assetsLiabilities.primary.id}
          label={
            <Stack direction={'row'} spacing={1}>
              <PeopleOutlined />
              <Typography>{assetsLiabilities.primary.name}</Typography>
            </Stack>
          }
        />
        <Tab
          value={assetsLiabilities.secondary?.id}
          label={
            <Stack direction={'row'} spacing={1}>
              <PeopleOutlined />
              <Typography>{assetsLiabilities.secondary?.name}</Typography>
            </Stack>
          }
        />
      </>
    ) : (
      <Tab
        value={assetsLiabilities.primary.id}
        label={
          <Stack direction={'row'} spacing={1}>
            <PeopleOutlined />
            <Typography>{assetsLiabilities.primary.name}</Typography>
          </Stack>
        }
      />
    );
  }, [assetsLiabilities, applicants]);

  useEffect(() => {
    if (assetsLiabilities) {
      setCurrentTab(assetsLiabilities.primary.id);
    }
  }, [assetsLiabilities]);

  return (
    <>
      {currentTab && (
        <Tabs
          value={currentTab}
          onChange={(_, value) => setCurrentTab(value)}
          sx={{ borderBottom: 1, borderColor: 'divider' }}
        >
          {applicantTabs}
        </Tabs>
      )}

      {assetsLiabilities?.household && (
        <TabPanel currentTab={currentTab} value={assetsLiabilities.household.id}>
          <AssetsAndLiabilitiesTable assetsLiabilities={assetsLiabilities.household} showHeaderTotals />
        </TabPanel>
      )}

      {assetsLiabilities?.primary && (
        <TabPanel currentTab={currentTab} value={assetsLiabilities.primary.id}>
          <AssetsAndLiabilitiesTable assetsLiabilities={assetsLiabilities.primary} showHeaderTotals />
        </TabPanel>
      )}

      {assetsLiabilities?.secondary && (
        <TabPanel currentTab={currentTab} value={assetsLiabilities.secondary.id}>
          <AssetsAndLiabilitiesTable assetsLiabilities={assetsLiabilities.secondary} showHeaderTotals />
        </TabPanel>
      )}
    </>
  );
};
