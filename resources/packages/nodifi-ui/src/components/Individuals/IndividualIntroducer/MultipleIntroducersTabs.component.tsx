import { Box, Tab, Tabs } from '@mui/material';
import { Dispatch, SetStateAction } from 'react';

export const MultipleIntroducersTabs = ({
  introducerData,
  activeTab,
  onSetActiveTab,
}: {
  introducerData: App.Crm.Individuals.Data.Responses.IndividualIntroducerData[];
  activeTab: number;
  onSetActiveTab: Dispatch<SetStateAction<number>>;
}) => {
  return (
    <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
      <Tabs
        value={activeTab}
        onChange={(_, value) => onSetActiveTab(value)}
        variant="scrollable"
        scrollButtons="auto"
        slotProps={{
          indicator: {
            sx: {
              display: 'none',
            },
          },
        }}
        sx={(theme) => ({
          backgroundColor: `${theme.palette.grey[50]} !important`,
          boxShadow: `inset 0px -4px 8px -4px ${theme.palette.grey[100]}`,
        })}
      >
        {introducerData.map((introducer, index) => (
          <Tab
            key={index}
            label={introducer.organisationName}
            sx={(theme) => ({
              '&.Mui-selected': {
                bgcolor: 'white',
                borderRadius: 2,
                boxShadow: `0px 4px 8px -4px ${theme.palette.blueGrey[200]}`,
              },
              py: 1.2,
              m: 1,
            })}
          />
        ))}
      </Tabs>
    </Box>
  );
};
