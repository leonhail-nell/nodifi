import Business from '@mui/icons-material/Business';
import FolderOutlined from '@mui/icons-material/FolderOutlined';
import LocalOfferOutlined from '@mui/icons-material/LocalOfferOutlined';
import PeopleAltOutlined from '@mui/icons-material/PeopleAltOutlined';
import TabContext from '@mui/lab/TabContext';
import TabList from '@mui/lab/TabList';
import TabPanel from '@mui/lab/TabPanel';
import { Box, Chip, Stack, Tab } from '@mui/material';
import { SyntheticEvent, useCallback, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  BusinessContacts,
  IndividualContacts,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  Resources,
} from '../../components';
import { LenderLogos, LoadingStatus } from '../../constants';
import { useLenderResources } from '../../hooks';
import { KeyOfLenderLogos, LenderResource } from '../../types';
import { BusinessContactsProps, IndividualContactsData } from './BrokerHub.page';

export const BrokerHubLenderResourcesSinglePage = () => {
  const [lender, setLender] = useState<LenderResource | null>(null);
  const [businessContacts, setBusinessContacts] = useState<BusinessContactsProps | null>(null);
  const [value, setValue] = useState('1');
  const [individualContacts, setIndividualContacts] = useState<IndividualContactsData>({});
  const [tags, setTags] = useState<string[]>([]);

  const params = useParams();
  const navigate = useNavigate();
  const { data, status } = useLenderResources({ type: 'knowledge' });

  const handleChange = useCallback((_: SyntheticEvent, newValue: string) => {
    setValue(newValue);
  }, []);

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    const lenderData: LenderResource | undefined = data?.data.find((item) => {
      return item.name === params.lender;
    });

    if (lenderData) {
      setLender(lenderData);

      setBusinessContacts({
        abn: '',
        acn: '',
        brokerSupport: lenderData.contacts['Broker Support'] || [],
        customerSupport: lenderData.contacts['Customer Support'] || [],
      });

      setIndividualContacts(lenderData.contacts['Individual']);
      setTags(lenderData.tags);
    }
  }, [status, data, params]);

  return (
    <PageContainer>
      <PageHeader>
        <NavigationBack label="Lenders" buttonProps={{ onClick: () => navigate(-1) }} />

        <PageTitle title={`${lender?.name ?? ''} Resources`} />
      </PageHeader>
      {lender && (
        <PageContent>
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

              <TabList onChange={handleChange} sx={{ borderBottom: 1, borderColor: 'divider' }}>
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
        </PageContent>
      )}
    </PageContainer>
  );
};
