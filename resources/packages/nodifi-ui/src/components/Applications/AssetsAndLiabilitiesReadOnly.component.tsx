import PeopleOutlined from '@mui/icons-material/PeopleOutlined';
import { Stack, StackProps, Tab, Tabs, Typography } from '@mui/material';
import { ReactNode, memo, useEffect, useState } from 'react';
import { AssetsAndLiabilitiesTable } from '../Blocks/AssetsAndLiabilities/AssetsAndLiabilitiesTable.component';

type AssetsAndLiabilitiesProps = {
  assetsLiabilities: App.Enablement.Data.Responses.ApplicationData['assetsLiabilities'];
};

interface TabPanelProps extends StackProps {
  children?: ReactNode;
  currentTab: string | null;
  value: string;
}

const TabPanel = memo(({ children, currentTab, value, ...rest }: TabPanelProps) => {
  return (
    currentTab === value && (
      <Stack role="tabpanel" hidden={currentTab !== value} id={value} aria-labelledby={value} {...rest}>
        {children}
      </Stack>
    )
  );
});

export const AssetsAndLiabilitiesReadOnly = ({ assetsLiabilities }: AssetsAndLiabilitiesProps) => {
  const [currentTab, setCurrentTab] = useState<string | null>(null);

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
          {assetsLiabilities.household && (
            <Tab
              value={assetsLiabilities.household?.id}
              label={
                <Stack direction={'row'} spacing={1}>
                  <PeopleOutlined />
                  <Typography>{assetsLiabilities.household?.name}</Typography>
                </Stack>
              }
            />
          )}

          <Tab
            value={assetsLiabilities.primary.id}
            label={
              <Stack direction={'row'} spacing={1}>
                <PeopleOutlined />
                <Typography>{assetsLiabilities.primary.name}</Typography>
              </Stack>
            }
          />

          {assetsLiabilities.secondary && (
            <Tab
              value={assetsLiabilities.secondary?.id}
              label={
                <Stack direction={'row'} spacing={1}>
                  <PeopleOutlined />
                  <Typography>{assetsLiabilities.secondary?.name}</Typography>
                </Stack>
              }
            />
          )}
        </Tabs>
      )}

      {assetsLiabilities.household && (
        <TabPanel currentTab={currentTab} value={assetsLiabilities.household.id}>
          <AssetsAndLiabilitiesTable assetsLiabilities={assetsLiabilities.household} showHeaderTotals showOwners />
        </TabPanel>
      )}

      {assetsLiabilities.primary && (
        <TabPanel currentTab={currentTab} value={assetsLiabilities.primary.id}>
          <AssetsAndLiabilitiesTable assetsLiabilities={assetsLiabilities.primary} showHeaderTotals showOwners />
        </TabPanel>
      )}

      {assetsLiabilities.secondary && (
        <TabPanel currentTab={currentTab} value={assetsLiabilities.secondary.id}>
          <AssetsAndLiabilitiesTable assetsLiabilities={assetsLiabilities.secondary} showHeaderTotals showOwners />
        </TabPanel>
      )}
    </>
  );
};
