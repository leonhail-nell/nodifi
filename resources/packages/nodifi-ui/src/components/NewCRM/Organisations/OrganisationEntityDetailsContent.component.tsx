import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import ExpandMore from '@mui/icons-material/ExpandMore';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import { Box, Button, Collapse, IconButton, Stack, Typography } from '@mui/material';
import { marked } from 'marked';
import { useState } from 'react';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { NewCrmInsights } from '../NewCrmInsights.component';
import { OrganinsationApplicationTable } from './OrganinsationApplicationTable.component';
import { OrganisationContactsTable } from './OrganisationContactsTable.component';
import { OrganisationLoansTable } from './OrganisationLoansTable.component';
import { OrganisationRelatedApplicationTable } from './OrganisationRelatedApplicationTable.component';

export const OrganisationEntityDetailsContent = () => {
  const [expanded, setExpanded] = useState(false);

  const collapsedSize = `${3 * 1.4}em`;

  const data = {
    address: '151 Pirie Street Adelaide, South Australia 5000',
    phone: '08 8511 1111',
    leadSource: 'Asset Finance Exchange',
    abnRegisteredDate: '01/01/2015',
    gstRegisteredDate: '01/01/2015',
    businessInfo: `<p>Wine Brothers, an e-commerce platform specialising in curated and artisanal wines, was founded in 2017 with the mission of making high-quality, small-batch wines accessible to a broader audience. The business was established by two brothers, Ben and Tom, who shared a passion for discovering unique and lesser-known vineyards. They recognised a gap in the market for a service that went beyond the standard offerings of large retailers, providing consumers with a more personal and educational wine-buying experience. By building direct relationships with independent winemakers, Wine Brothers has been able to offer a distinctive selection that highlights the stories and craftsmanship behind each bottle.</p><h3>Retail Sales</h3><p>Wine Brothers stock and sell the following types of products:</p><ul><li><strong>Wine</strong></li><li><strong>Spirits</strong></li><li><strong>Beer</strong></li></ul><h3>Business Model</h3><p>The core of Wine Brothers' business model is a commitment to quality over quantity. The company meticulously handpicks every wine in its portfolio, focusing on sustainable practices, organic and biodynamic production, and innovative winemaking techniques. This rigorous selection process ensures that each wine represents the best of its region and varietal. The business has also leveraged digital marketing and a user-friendly online platform to create a strong brand identity and educational content that fosters a loyal customer base.</p><h3>History</h3><p>Over the past eight years, Wine Brothers has expanded from a local Sydney operation to a nationwide e-commerce leader, diversifying into curated subscriptions and corporate gifting while prioritising customer service, efficient logistics, and support for small-scale producers.</p>`,
  };

  return (
    <Stack spacing={3}>
      <NewCrmInsights />

      <Typography variant={'h4'}>Business Details</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <LocationOnOutlined />
          </IconButton>
          <KeyValue keyText={'Address'} valueText={data.address} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <LocalPhoneOutlined />
          </IconButton>
          <KeyValue keyText={'Phone'} valueText={data.phone} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <CampaignOutlined />
          </IconButton>
          <KeyValue keyText={'Original Lead Source'} valueText={data.leadSource} />
        </Stack>
      </LayoutGrid>

      <Stack>
        <Typography variant={'body2'}>Other Business Information</Typography>
        <Stack spacing={5} direction={'row'} alignContent={'center'}>
          <KeyValue keyText={'ABN Registered Date'} valueText={data.abnRegisteredDate} />
          <KeyValue keyText={'GST Registered Date'} valueText={data.gstRegisteredDate} />
        </Stack>
      </Stack>

      <Stack spacing={1}>
        <Typography variant="body2" color="textSecondary">
          Business Background
        </Typography>

        <Box
          sx={{
            whiteSpace: 'normal',
            lineHeight: 1.4,
          }}
        >
          <Collapse in={expanded} collapsedSize={collapsedSize} timeout="auto" sx={{ overflow: 'hidden' }}>
            <Box
              dangerouslySetInnerHTML={{ __html: marked.parse(data.businessInfo ?? '') }}
              sx={{
                'p, div': { margin: 0 },
              }}
            />
          </Collapse>
        </Box>

        <Button
          onClick={() => setExpanded(!expanded)}
          color={'info'}
          sx={{ boxShadow: expanded ? 'none' : '0px -17px 10px 2px white' }}
          endIcon={<ExpandMore sx={{ transform: expanded ? 'rotate(180deg)' : 'rotate(0deg)', transition: '200ms' }} />}
          size={'small'}
        >
          {expanded ? 'View Less' : 'View More'}
        </Button>
      </Stack>

      <OrganisationContactsTable />
      <OrganinsationApplicationTable />
      <OrganisationLoansTable />
      <OrganisationRelatedApplicationTable />
    </Stack>
  );
};
