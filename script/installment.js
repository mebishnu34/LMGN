function calculateLoan()
{
    let principal = parseFloat(document.getElementById("loanAmount").value);

    let annualRate = parseFloat(document.getElementById("intrate").value);
    let years = parseFloat(document.getElementById("years").value);

    let months = years * 12;

    // Monthly interest rate
    let monthlyRate = annualRate / 100 / 12;

    // EMI formula
    let emi = principal *
              monthlyRate *
              Math.pow(1 + monthlyRate, months) /
              (Math.pow(1 + monthlyRate, months) - 1);

    emi = Math.round(emi * 100) / 100;

    let balance = principal;
    let totalInterest = 0;
    let totalPayment = 0;

    let html = "";

    for (let i = 1; i <= months; i++)
    {
        let openingBalance = balance;

        // Monthly interest
        let interest = balance * monthlyRate;

        // Principal portion
        let principalPayment = emi - interest;

        // Last installment adjustment
        if (i == months)
        {
            principalPayment = balance;
            emi = principalPayment + interest;
        }

        balance = balance - principalPayment;

        if (balance < 0)
            balance = 0;

        totalInterest += interest;
        totalPayment += emi;

        html += `
        <tr>
            <td style="text-align:center"><font face="Fontasy Himali">${i}</font></td>
            <td><font face="Fontasy Himali">${openingBalance.toFixed(2)}</font></td>
            <td><font face="Fontasy Himali">${emi.toFixed(2)}</font></td>
            <td><font face="Fontasy Himali">${interest.toFixed(2)}</font></td>
            <td><font face="Fontasy Himali">${principalPayment.toFixed(2)}</font></td>
            <td><font face="Fontasy Himali">${balance.toFixed(2)}</font></td>
        </tr>`;
    }

    document.getElementById("loanTable").innerHTML = html;

    document.getElementById("summary").innerHTML =
        "<b>Monthly Installment:</b> " + emi.toFixed(2) +
        " &nbsp;&nbsp; " +
        "<b>Total Interest:</b> " + totalInterest.toFixed(2) +
        " &nbsp;&nbsp; " +
        "<b>Total Payment:</b> " + totalPayment.toFixed(2);
}

calculateLoan();