import { TabContext, TabList } from '@mui/lab';
import { Stack, useTheme } from '@mui/material';
import { NodifiEnumKindsBusiness } from '@nodifi/types';
import { Dispatch, SetStateAction, useMemo } from 'react';
import { DocumentCollectionRequestsTabPanels } from './DocumentCollectionRequestsTabPanels.component';
import { DocumentCollectionRequestsTabs } from './DocumentCollectionRequestsTabs.component';
type DocumentCollectionRequestConfigurationProps = {
  tabValue: string;
  setCurrentTab: Dispatch<SetStateAction<string>>;
  hasRequestedDocuments: (subjectId: string) => boolean;
  individualsData: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[];
  entitiesData: App.ApplicationForms.Data.Responses.BusinessData[];
};

export const DocumentCollectionRequestConfiguration = ({
  tabValue,
  setCurrentTab,
  hasRequestedDocuments,
  individualsData,
  entitiesData,
}: DocumentCollectionRequestConfigurationProps) => {
  const theme = useTheme();
  const subjects = useMemo(() => [...individualsData, ...entitiesData], [individualsData, entitiesData]);

  return (
    <Stack spacing={1}>
      <TabContext value={tabValue}>
        <Stack spacing={1} direction={'row'}>
          <TabList
            onChange={(_, value) => setCurrentTab(value)}
            sx={{
              borderRight: 1,
              borderColor: 'divider',
              width: 220,
              flexShrink: 0,
              '& .MuiTab-root.Mui-selected': { color: theme.palette.primary.main },
            }}
            orientation="vertical"
            slotProps={{
              indicator: {
                sx: {
                  bgcolor: theme.palette.primary.main,
                },
              },
            }}
          >
            <DocumentCollectionRequestsTabs isHeading label="Individuals" />
            {individualsData.map((person) => (
              <DocumentCollectionRequestsTabs
                key={person.id}
                label={person.name}
                value={person.id}
                isChecked={hasRequestedDocuments(person.id)}
              />
            ))}
            {entitiesData.length > 0 && <DocumentCollectionRequestsTabs isHeading label="Entities" />}
            {entitiesData.map((entity) => (
              <DocumentCollectionRequestsTabs
                key={entity.id}
                label={entity.name}
                value={entity.id}
                isChecked={hasRequestedDocuments(entity.id)}
              />
            ))}
          </TabList>
          {subjects.map((subject, index) => (
            <DocumentCollectionRequestsTabPanels
              title={subject.name}
              index={index}
              isBusiness={!!entitiesData.find((entity) => entity.id === subject.id)}
              value={subject.id}
              key={subject.id}
              showIdentificationDocuments={
                'entityType' in subject ? subject.entityType?.id === NodifiEnumKindsBusiness.Trust : true
              }
            />
          ))}
        </Stack>
      </TabContext>
    </Stack>
  );
};
