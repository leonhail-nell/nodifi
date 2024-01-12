import {
  BusinessContacts,
  IndividualContacts,
  LenderResource,
  PageContainer,
  PageHeader,
  PageTitle,
  Resources,
} from '@/components';
import { LenderLogos, LoadingStatus } from '@/constants';
import { useLenderResources } from '@/hooks';
import { BusinessContactsProps, IndividualContactsData, TabPanelProps } from '@/pages';
import { KeyOfLenderLogos } from '@/types';
import { Business, FolderOutlined, LocalOfferOutlined, PeopleAltOutlined } from '@mui/icons-material';
import { Box, Chip, Stack, Tab, Tabs } from '@mui/material';
import { SyntheticEvent, useCallback, useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';

export const BrokerHubLenderResourcesSinglePage = () => {
  const params = useParams();
  const { data, status } = useLenderResources({ type: 'knowledge' });

  const [lender, setLender] = useState<LenderResource | null>(null);
  const [businessContacts, setBusinessContacts] = useState<BusinessContactsProps | null>(null);
  const [value, setValue] = useState(0);
  const [individualContacts, setIndividualContacts] = useState<IndividualContactsData>({});
  const [individualContactKeys, setIndividualContactKeys] = useState<string[]>([]);
  const [tags, setTags] = useState<string[]>([]);

  const handleChange = useCallback((_: SyntheticEvent, newValue: number) => {
    setValue(newValue);
  }, []);

  const TabPanel = useCallback((props: TabPanelProps) => {
    const { children, value, index, ...other } = props;
    return (
      <div role="tabpanel" hidden={value !== index} {...other}>
        {value === index && <Box>{children}</Box>}
      </div>
    );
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
      setIndividualContactKeys(Object.keys(lenderData.contacts['Individual']));
      setTags(lenderData.tags);
    }
  }, [status, data, params]);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title={'Lender Resources' + (lender && ` - ${lender.name}`)} />
      </PageHeader>

      {lender && (
        <Stack spacing={2}>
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
                tags.map((tag) => <Chip icon={<LocalOfferOutlined />} sx={{ pl: 0.5 }} color="primary" label={tag} />)}
            </Stack>
          </Stack>

          <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
            <Tabs value={value} onChange={handleChange}>
              <Tab icon={<Business />} iconPosition="start" label="Business Contacts" />
              <Tab icon={<PeopleAltOutlined />} iconPosition="start" label="Individual Contacts" />
              <Tab icon={<FolderOutlined />} iconPosition="start" label="Resources" />
            </Tabs>
          </Box>

          <TabPanel value={value} index={0}>
            {businessContacts && (
              <BusinessContacts
                abn={businessContacts?.abn}
                acn={businessContacts?.acn}
                brokerSupport={businessContacts.brokerSupport}
                customerSupport={businessContacts.customerSupport}
              />
            )}
          </TabPanel>

          <TabPanel value={value} index={1}>
            <IndividualContacts keys={individualContactKeys} data={individualContacts} />
          </TabPanel>

          <TabPanel value={value} index={2}>
            {lender && <Resources boxFolderId={lender['box-folder-id']} />}
          </TabPanel>
        </Stack>
      )}
    </PageContainer>
  );
};
