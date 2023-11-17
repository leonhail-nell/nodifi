import { LenderResource } from '@/components';
import { LoadingStatus } from '@/constants';
import { useLenderResources } from '@/hooks';
import { BusinessContacts, IndividualContacts, Resources } from '@/pages/BrokerHub/components';
import {
  AppLoanTypeChipProp,
  BusinessContactsProps,
  IndividualContactsData,
  TabPanelProps,
} from '@/pages/BrokerHub/types';
import { KeyOfLenderLogos, LenderLogos } from '@/types';
import {
  Business,
  FmdGoodOutlined,
  FolderOutlined,
  KeyboardBackspaceOutlined,
  LaunchOutlined,
  LocalOfferOutlined,
  PeopleAltOutlined,
} from '@mui/icons-material';
import { Box, Chip, Container, IconButton, Stack, Tab, Tabs, Typography } from '@mui/material';
import { SyntheticEvent, useCallback, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const BrokerHubLenderResourcesSinglePage = () => {
  const params = useParams();
  const navigate = useNavigate();
  const {
    getLenderResources: { data, status },
  } = useLenderResources({ type: 'knowledge' });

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

  const AppLoanTypeChip = ({ tag }: AppLoanTypeChipProp) => {
    const types = {
      Secured: 'LMG Asset',
      Unsecured: 'LMG Personal',
      Consumer: 'LMG Consumer',
      Commercial: 'LMG Commercial',
    };
    return (
      <Chip icon={<LocalOfferOutlined />} sx={{ pl: 0.5 }} color="primary" label={types[tag as keyof typeof types]} />
    );
  };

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

      setTags([...lenderData['applicant-types'], ...lenderData['loan-types']]);
    }
  }, [status, data, params]);

  return (
    <Container>
      <Box sx={{ width: '100%', maxWidth: '1080px', margin: 'auto' }}>
        <Stack direction="column" sx={{ mb: 4 }}>
          <Stack direction="row" justifyContent={'space-between'}>
            <Typography variant="h1" sx={{ fontWeight: 700, letterSpacing: -1.5 }}>
              Lender Resources {lender && `| ${lender.name}`}
            </Typography>
            <IconButton onClick={() => navigate(-1)}>
              <KeyboardBackspaceOutlined />
            </IconButton>
          </Stack>
        </Stack>
        {lender && (
          <>
            <Stack direction="row" sx={{ mb: 4 }} spacing={4}>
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
              <Stack direction="column" spacing={2}>
                <Stack direction="row" spacing={2}>
                  <FmdGoodOutlined />
                  <Typography>&mdash;</Typography>
                </Stack>
                <Stack direction="row" spacing={2}>
                  <LaunchOutlined />
                  <Stack direction="column" spacing={1}>
                    <Typography>&mdash;</Typography>
                    <Stack direction="row" spacing={1}>
                      {tags.map((tag) => (
                        <AppLoanTypeChip tag={tag} key={tag} />
                      ))}
                    </Stack>
                  </Stack>
                </Stack>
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
          </>
        )}
      </Box>
    </Container>
  );
};
