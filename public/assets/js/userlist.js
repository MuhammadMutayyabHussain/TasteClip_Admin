import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
import { getFirestore, collection, query, orderBy, limit, startAfter, endBefore, getDocs } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-firestore.js";

const firebaseConfig = {
    apiKey: "AIzaSyDyE6sKNwaBfcd9IstXgpoODv5hZIxFh0o",
    authDomain: "tasteclip-21160.firebaseapp.com",
    projectId: "tasteclip-21160",
    storageBucket: "tasteclip-21160.appspot.com",
    messagingSenderId: "966465668140",
    appId: "1:966465668140:web:d84b37c00f70cdd5adbd89",
    measurementId: "G-BTDGJSD9VL"
};

const app = initializeApp(firebaseConfig);
const db = getFirestore(app);

const userTableBody = document.getElementById('userTableBody');
const nextPageBtn = document.getElementById('nextPageBtn');
const prevPageBtn = document.getElementById('prevPageBtn');

const pageSize = 5;
let lastVisible = null;
let firstVisible = null;
let currentPage = 1;

async function fetchUsers(direction = null) {
    try {
        let queryRef = collection(db, 'email_user');

        if (direction === 'next') {
            queryRef = query(queryRef, orderBy('email'), startAfter(lastVisible), limit(pageSize));
            currentPage++;
        } else if (direction === 'prev') {
            queryRef = query(queryRef, orderBy('email'), endBefore(firstVisible), limit(pageSize));
            currentPage--;
        } else {
            queryRef = query(queryRef, orderBy('email'), limit(pageSize));
            currentPage = 1;
        }

        const querySnapshot = await getDocs(queryRef);

        if (!querySnapshot.empty) {
            userTableBody.innerHTML = '';

            let startingID = (currentPage - 1) * pageSize + 1;

            querySnapshot.forEach((doc) => {
                const userData = doc.data();
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${startingID++}</td>
                    <td>${userData.fullName}</td>
                    <td>${userData.userName}</td>
                    <td>${userData.email}</td>
                `;
                userTableBody.appendChild(row);
            });

            firstVisible = querySnapshot.docs[0];
            lastVisible = querySnapshot.docs[querySnapshot.docs.length - 1];

            prevPageBtn.disabled = currentPage === 1;
            nextPageBtn.disabled = querySnapshot.docs.length < pageSize;
        } else {
            console.error("No more data.");
        }
    } catch (error) {
        console.error("Error fetching users: ", error);
    }
}

nextPageBtn.addEventListener('click', () => fetchUsers('next'));
prevPageBtn.addEventListener('click', () => fetchUsers('prev'));

fetchUsers();
