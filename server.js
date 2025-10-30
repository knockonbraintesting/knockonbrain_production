require('dotenv').config();
const express = require('express');
const cors = require('cors');
const requestIp = require('request-ip');
const cookieParser = require('cookie-parser');
const { Web3 } = require('web3');
const axios = require('axios');

const app = express();
const corsOptions = {
    origin: 'https://knockonbrain.com/',
    methods: 'GET,POST',
    allowedHeaders: 'Content-Type, Authorization',
};

app.use(cors(corsOptions));
app.use(express.json());
app.use(requestIp.mw());
app.use(cookieParser());

const web3 = new Web3(process.env.POLYGON_RPC_URL);
const senderAddress = process.env.SENDER_ADDRESS;
const privateKey = process.env.PRIVATE_KEY;
const kobContractAddress = process.env.KOB_CONTRACT_ADDRESS;

const claimedAddresses = new Set();
const rewardedIPs = new Set();

const tokenABI = [
    {
        "inputs": [
            { "internalType": "string", "name": "name_", "type": "string" },
            { "internalType": "string", "name": "symbol_", "type": "string" },
            { "internalType": "uint8", "name": "decimals_", "type": "uint8" },
            { "internalType": "uint256", "name": "totalSupply_", "type": "uint256" },
            { "internalType": "address", "name": "serviceFeeReceiver_", "type": "address" },
            { "internalType": "uint256", "name": "serviceFee_", "type": "uint256" }
        ],
        "stateMutability": "payable",
        "type": "constructor"
    },
    {
        "anonymous": false,
        "inputs": [
            { "indexed": true, "internalType": "address", "name": "owner", "type": "address" },
            { "indexed": true, "internalType": "address", "name": "spender", "type": "address" },
            { "indexed": false, "internalType": "uint256", "name": "value", "type": "uint256" }
        ],
        "name": "Approval",
        "type": "event"
    },
    {
        "anonymous": false,
        "inputs": [
            { "indexed": true, "internalType": "address", "name": "previousOwner", "type": "address" },
            { "indexed": true, "internalType": "address", "name": "newOwner", "type": "address" }
        ],
        "name": "OwnershipTransferred",
        "type": "event"
    },
    {
        "anonymous": false,
        "inputs": [
            { "indexed": true, "internalType": "address", "name": "owner", "type": "address" },
            { "indexed": true, "internalType": "address", "name": "token", "type": "address" },
            { "indexed": false, "internalType": "enum TokenType", "name": "tokenType", "type": "uint8" },
            { "indexed": false, "internalType": "uint256", "name": "version", "type": "uint256" }
        ],
        "name": "TokenCreated",
        "type": "event"
    },
    {
        "anonymous": false,
        "inputs": [
            { "indexed": true, "internalType": "address", "name": "from", "type": "address" },
            { "indexed": true, "internalType": "address", "name": "to", "type": "address" },
            { "indexed": false, "internalType": "uint256", "name": "value", "type": "uint256" }
        ],
        "name": "Transfer",
        "type": "event"
    },
    {
        "inputs": [],
        "name": "VERSION",
        "outputs": [{ "internalType": "uint256", "name": "", "type": "uint256" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "owner", "type": "address" },
            { "internalType": "address", "name": "spender", "type": "address" }
        ],
        "name": "allowance",
        "outputs": [{ "internalType": "uint256", "name": "", "type": "uint256" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "spender", "type": "address" },
            { "internalType": "uint256", "name": "amount", "type": "uint256" }
        ],
        "name": "approve",
        "outputs": [{ "internalType": "bool", "name": "", "type": "bool" }],
        "stateMutability": "nonpayable",
        "type": "function"
    },
    {
        "inputs": [{ "internalType": "address", "name": "account", "type": "address" }],
        "name": "balanceOf",
        "outputs": [{ "internalType": "uint256", "name": "", "type": "uint256" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [],
        "name": "decimals",
        "outputs": [{ "internalType": "uint8", "name": "", "type": "uint8" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "spender", "type": "address" },
            { "internalType": "uint256", "name": "subtractedValue", "type": "uint256" }
        ],
        "name": "decreaseAllowance",
        "outputs": [{ "internalType": "bool", "name": "", "type": "bool" }],
        "stateMutability": "nonpayable",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "spender", "type": "address" },
            { "internalType": "uint256", "name": "addedValue", "type": "uint256" }
        ],
        "name": "increaseAllowance",
        "outputs": [{ "internalType": "bool", "name": "", "type": "bool" }],
        "stateMutability": "nonpayable",
        "type": "function"
    },
    {
        "inputs": [],
        "name": "name",
        "outputs": [{ "internalType": "string", "name": "", "type": "string" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [],
        "name": "owner",
        "outputs": [{ "internalType": "address", "name": "", "type": "address" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [],
        "name": "renounceOwnership",
        "outputs": [],
        "stateMutability": "nonpayable",
        "type": "function"
    },
    {
        "inputs": [],
        "name": "symbol",
        "outputs": [{ "internalType": "string", "name": "", "type": "string" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [],
        "name": "totalSupply",
        "outputs": [{ "internalType": "uint256", "name": "", "type": "uint256" }],
        "stateMutability": "view",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "recipient", "type": "address" },
            { "internalType": "uint256", "name": "amount", "type": "uint256" }
        ],
        "name": "transfer",
        "outputs": [{ "internalType": "bool", "name": "", "type": "bool" }],
        "stateMutability": "nonpayable",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "sender", "type": "address" },
            { "internalType": "address", "name": "recipient", "type": "address" },
            { "internalType": "uint256", "name": "amount", "type": "uint256" }
        ],
        "name": "transferFrom",
        "outputs": [{ "internalType": "bool", "name": "", "type": "bool" }],
        "stateMutability": "nonpayable",
        "type": "function"
    },
    {
        "inputs": [
            { "internalType": "address", "name": "newOwner", "type": "address" }
        ],
        "name": "transferOwnership",
        "outputs": [],
        "stateMutability": "nonpayable",
        "type": "function"
    }
];


const kobContract = new web3.eth.Contract(tokenABI, kobContractAddress);

let tokensSentToday = 0; 
const DAILY_TOKEN_LIMIT = 5; 

function resetDailyTokenCounter() {
    tokensSentToday = 0;
    console.log("Daily token counter reset.");
}

const now = new Date();
const timeUntilMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 0) - now;
setTimeout(() => {
    resetDailyTokenCounter();
    setInterval(resetDailyTokenCounter, 24 * 60 * 60 * 1000); 
}, timeUntilMidnight);

async function sendKOB(recipientAddress) {
    const amount = web3.utils.toWei('5', 'ether'); 

    const senderBalance = await kobContract.methods.balanceOf(senderAddress).call();
    if (parseFloat(senderBalance) < parseFloat(amount)) {
        throw new Error('Insufficient balance to send KOB tokens.');
    }

    const tx = {
        from: senderAddress,
        to: kobContractAddress,
        data: kobContract.methods.transfer(recipientAddress, amount).encodeABI(),
        gas: 100000,
        gasPrice: await web3.eth.getGasPrice()
    };

    const signedTx = await web3.eth.accounts.signTransaction(tx, privateKey);
    const receipt = await web3.eth.sendSignedTransaction(signedTx.rawTransaction);

    return {
        transactionHash: receipt.transactionHash,
        gasUsed: receipt.gasUsed.toString(),
        blockNumber: receipt.blockNumber.toString(),
        recipient: recipientAddress
    };
}

async function isVpn(ip) {
    try {
        const response = await axios.get(`https://ipinfo.io/${ip}/json?token=${process.env.IPINFO_API_KEY}`);
        const isVpn = response.data.org && (response.data.org.includes('VPN') || response.data.org.includes('Proxy'));
        return isVpn;
    } catch (error) {
        console.error('Error checking VPN:', error);
        return false;
    }
}

app.post('/reward', async (req, res) => {
    const { recipient } = req.body;
    const userIP = req.clientIp;
    const claimedCookie = req.cookies[`claimed_${recipient}`];

    if (claimedAddresses.has(recipient) || claimedCookie) {
        return res.status(400).json({ success: false, message: 'User has already received the reward.' });
    }

    if (tokensSentToday >= DAILY_TOKEN_LIMIT) {
        return res.status(400).json({ success: false, message: 'Daily token limit reached. Try again tomorrow.' });
    }

    const vpnDetected = await isVpn(userIP);

    if (vpnDetected) {
        return res.status(400).json({ success: false, message: 'VPN usage detected. Reward not allowed.' });
    }

    try {
        const receipt = await sendKOB(recipient);
        claimedAddresses.add(recipient);
        res.cookie(`claimed_${recipient}`, true, { httpOnly: true, maxAge: 30 * 24 * 60 * 60 * 1000 });
        rewardedIPs.add(userIP);
        
        tokensSentToday += 1;
        
        res.json({ success: true, receipt });
    } catch (error) {
        console.error('Transaction error:', error);
        res.status(500).json({ success: false, error: error.message });
    }
});

const PORT = process.env.PORT || 8083;
app.listen(PORT, () => {
    console.log(`Server running on port ${PORT}`);
});
