import Business from '@mui/icons-material/Business';
import FolderOutlined from '@mui/icons-material/FolderOutlined';
import LocalOfferOutlined from '@mui/icons-material/LocalOfferOutlined';
import PeopleAltOutlined from '@mui/icons-material/PeopleAltOutlined';
import { TabContext, TabList, TabPanel } from '@mui/lab';
import { Box, Chip, Stack, Tab } from '@mui/material';
import { LenderResource } from '@nodifi/types';
import { LenderLogos } from '../../constants';
import { KeyOfLenderLogos } from '../../types';
import { BusinessContactsProps, IndividualContactsData } from '../../types/brokerhub';
import { BusinessContacts } from './BusinessContacts.component';
import { IndividualContacts } from './IndividualContacts.components';
import { Resources } from './Resources.component';

interface BrokerHubLenderResourcesSinglePageContentProps {
  lender: LenderResource;
  businessContacts: BusinessContactsProps | null;
  value: string;
  individualContacts: IndividualContactsData;
  tags: string[];
  onChange: (value: string) => void;
}

export const BrokerHubLenderResourcesSinglePageContent = ({
  lender,
  businessContacts,
  value,
  individualContacts,
  tags,
  onChange,
}: BrokerHubLenderResourcesSinglePageContentProps) => {
  return (
    <TabContext value={value}>
      <Stack spacing={4}>
        <Stack direction="row" spacing={4}>
          <Box
            component="img"
            sx={{
              maxWidth: '150px',
              maxHeight: '40px',
              justifySelf: 'center',
            }}
            src={LenderLogos[lender.name as KeyOfLenderLogos]}
            alt={lender.name}
          />
          <Stack direction="row" spacing={1}>
            {tags &&
              tags.map((tag, index) => (
                <Chip
                  key={`chip-${index}`}
                  icon={<LocalOfferOutlined />}
                  sx={{ pl: 0.5 }}
                  color="primary"
                  label={tag}
                />
              ))}
          </Stack>
        </Stack>

        <TabList onChange={(_, value) => onChange(value)} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tab value="1" icon={<Business />} iconPosition="start" label="Business Contacts" />
          <Tab value="2" icon={<PeopleAltOutlined />} iconPosition="start" label="Individual Contacts" />
          <Tab value="3" icon={<FolderOutlined />} iconPosition="start" label="Resources" />
        </TabList>
      </Stack>

      <TabPanel value="1" sx={{ padding: 0 }}>
        {businessContacts && (
          <BusinessContacts
            abn={businessContacts?.abn}
            acn={businessContacts?.acn}
            brokerSupport={businessContacts.brokerSupport}
            customerSupport={businessContacts.customerSupport}
          />
        )}
      </TabPanel>

      <TabPanel value="2" sx={{ padding: 0 }}>
        <IndividualContacts contacts={individualContacts} />
      </TabPanel>

      <TabPanel value="3" sx={{ padding: 0 }}>
        {lender && <Resources boxFolderId={lender['box-folder-id']} />}
      </TabPanel>
    </TabContext>
  );
};
